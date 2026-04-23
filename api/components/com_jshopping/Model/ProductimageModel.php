<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Lib\Ie\Image;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductimageModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'image';
    protected $pkField = 'image_id';
    protected $orderingField = 'ordering';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['image_name'])) return null;
        return $this->findByKeys('#__jshopping_products_images', 'image_id',
            ['product_id' => $data['product_id'], 'image_name' => $data['image_name']]);
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
        // image_name is required unless the controller already resolved it from base64
        if (empty($data['image_name']) && empty($data['image.base64']) && empty($data['image.url'])) {
            throw new Save('Missing required field: image_name or image.base64 or image.url', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['image_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        if (!empty($data['image.base64'])) {
            $image_name = $this->saveFileByBase64($data['image.base64'], JSFactory::getConfig()->image_product_path, $data['image_name'] ?? null, 'jpg');
            $data['image_name'] = $image_name;
            unset($data['image.base64']);
            $this->productImagesGenerate($image_name, JSFactory::getConfig()->image_product_path);
        }
        if (!empty($data['image.url'])) {
            $image_name = $this->saveFileByUrl($data['image.url'], JSFactory::getConfig()->image_product_path, $data['image_name'] ?? null, 'jpg');
            $data['image_name'] = $image_name;
            unset($data['image.url']);
            $this->productImagesGenerate($image_name, JSFactory::getConfig()->image_product_path);
        }
        $id = parent::saveItem($data);
        $this->updateMainImageProduct($data['product_id']);
        return $id;
    }

    public function productImagesGenerate($image_name, $dir) {
        $content = file_get_contents($dir.'/'.$image_name);
        return Image::generateProductImageFiles($image_name, $content);
    }

    protected function updateMainImageProduct($product_id){
        $product = JSFactory::getTable('product');
        $product->load($product_id);
        if (!$product->image) {
            $list = $this->getListImages($product_id);
            if (!empty($list[0]->image_name)) {
                $product->image = $list[0]->image_name;
                $product->store();
            }
        }
    }

    protected function getListImages($pid) {
        $db = Factory::getDbo();
        $query = "SELECT I.*, IF(P.image=I.image_name,0,1) as sort FROM `#__jshopping_products_images` as I
                left Join `#__jshopping_products` as P on P.product_id=I.product_id
                WHERE I.product_id=".(int)$pid." ORDER BY sort, I.ordering";
        $db->setQuery($query);
        return $db->loadObJectList();
    }
}
