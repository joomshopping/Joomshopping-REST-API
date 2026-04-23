<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Api\Model\ProductimageModel;
use Joomla\Component\Jshopping\Api\Model\ProductsattrModel;
use Joomla\Component\Jshopping\Api\Model\Productsattr2Model;
use Joomla\Component\Jshopping\Api\Model\ProductsfileModel;
use Joomla\Component\Jshopping\Api\Model\ProductspriceModel;
use Joomla\Component\Jshopping\Api\Model\ProductsvideoModel;
use Joomla\Component\Jshopping\Api\Model\ReviewModel;
use Joomla\Component\Jshopping\Api\Model\ProductsrelationModel;
use Joomla\Component\Jshopping\Api\Model\ProductsfreeattrModel;
use Joomla\Component\Jshopping\Api\Model\TaxModel;
use Joomla\Component\Jshopping\Api\Model\CurrencyModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'product';
    protected $pkField = 'product_id';

    public function saveItem(array $data): int
    {
        $categoryIds = isset($data['categories']) ? (array) $data['categories'] : null;
        $images      = isset($data['images']) ? (array) $data['images'] : null;
        $attrs       = isset($data['attrs']) ? (array) $data['attrs'] : null;
        $attrs2      = isset($data['attrs2']) ? (array) $data['attrs2'] : null;
        $files       = isset($data['files']) ? (array) $data['files'] : null;
        $prices      = isset($data['prices']) ? (array) $data['prices'] : null;
        $videos      = isset($data['videos']) ? (array) $data['videos'] : null;
        $reviews     = isset($data['reviews']) ? (array) $data['reviews'] : null;
        $relations   = isset($data['relations']) ? (array) $data['relations'] : null;
        $freeattrs   = isset($data['freeattrs']) ? (array) $data['freeattrs'] : null;
        $fields      = isset($data['fields']) ? (array) $data['fields'] : null;
        unset($data['categories'], $data['images'], $data['attrs'], $data['attrs2'], $data['files'], $data['prices'], $data['videos'], $data['reviews'], $data['relations'], $data['freeattrs'], $data['fields']);

        $id = parent::saveItem($data);

        if ($categoryIds !== null) {
            $this->saveCategories($id, $categoryIds);
        }
        if ($images !== null) {
            $this->saveImages($id, $images);
        }
        if ($attrs !== null) {
            $this->saveAttrs($id, $attrs);
        }
        if ($attrs2 !== null) {
            $this->saveAttrs2($id, $attrs2);
        }
        if ($files !== null) {
            $this->saveFiles($id, $files);
        }
        if ($prices !== null) {
            $this->savePrices($id, $prices);
        }
        if ($videos !== null) {
            $this->saveVideos($id, $videos);
        }
        if ($reviews !== null) {
            $this->saveReviews($id, $reviews);
        }
        if ($relations !== null) {
            $this->saveRelations($id, $relations);
        }
        if ($freeattrs !== null) {
            $this->saveFreeattrs($id, $freeattrs);
        }
        if ($fields !== null) {
            $this->saveFields($id, $fields);
        }

        return $id;
    }

    protected function getNewItemsDafaultFieldDatas($data){
        return [
            'product_date_added' => date('Y-m-d H:i:s'),
            'product_tax_id'     => TaxModel::getFirstId(),
            'currency_id'        => CurrencyModel::getFirstId(),
        ];
    }
    protected function getEditItemsDafaultFieldDatas($data){
        return [
            'date_modify' => date('Y-m-d H:i:s'),
        ];
    }

    private function saveFreeattrs(int $productId, array $freeattrs): void
    {
        $model = new ProductsfreeattrModel();
        foreach ($freeattrs as $freeattr) {
            $freeattr['product_id'] = $productId;
            $model->validateAddData($freeattr);
            $model->saveItem($freeattr);
        }
    }

    private function saveFields(int $productId, array $fields): void
    {
        $model = new ProductfieldModel();
        $data = [];
        $data['product_id'] = $productId;
        $data['fields'] = $fields;
        $model->validateAddData($data);
        $model->saveItem($data);
    }

    private function saveRelations(int $productId, array $relations): void
    {
        $model = new ProductsrelationModel();
        foreach ($relations as $relationData) {
            if (is_numeric($relationData)) {
                $relationData = ['product_related_id' => (int) $relationData];
            }
            $relationData['product_id'] = $productId;
            $model->validateAddData($relationData);
            $model->saveItem($relationData);
        }
    }

    private function saveImages(int $productId, array $images): void
    {
        $model          = new ProductimageModel();
        foreach ($images as $imageData) {
            // if (!is_array($imageData)){
            //     throw new Save('Error format images item', 400);
            // }
            $imageData['product_id'] = $productId;
            $model->validateAddData($imageData);
            $model->saveItem($imageData);
        }        
    }

    private function saveVideos(int $productId, array $videos): void
    {
        $model = new ProductsvideoModel();
        foreach ($videos as $videoData) {
            $videoData['product_id'] = $productId;
            $model->validateAddData($videoData);
            $model->saveItem($videoData);
        }
    }

    private function saveReviews(int $productId, array $reviews): void
    {
        $model = new ReviewModel();
        foreach ($reviews as $reviewData) {
            $reviewData['product_id'] = $productId;
            $model->validateAddData($reviewData);
            $model->saveItem($reviewData);
        }
    }

    private function savePrices(int $productId, array $prices): void
    {
        $model = new ProductspriceModel();
        foreach ($prices as $priceData) {
            $priceData['product_id'] = $productId;
            $model->validateAddData($priceData);
            $model->saveItem($priceData);
        }
    }

    private function saveFiles(int $productId, array $files): void
    {
        $model = new ProductsfileModel();
        foreach ($files as $fileData) {
            $fileData['product_id'] = $productId;
            $model->validateAddData($fileData);
            $model->saveItem($fileData);
        }
    }

    private function saveAttrs(int $productId, array $attrs): void
    {
        $model = new ProductsattrModel();
        foreach ($attrs as $attrData) {
            $attrData['product_id'] = $productId;
            $model->validateAddData($attrData);
            $model->saveItem($attrData);
        }
    }

    private function saveAttrs2(int $productId, array $attrs2): void
    {
        $model = new Productsattr2Model();
        foreach ($attrs2 as $attrData) {
            $attrData['product_id'] = $productId;
            $model->validateAddData($attrData);
            $model->saveItem($attrData);
        }
    }

    private function setProductMainImage(int $productId, string $imageName): void
    {
        $table = JSFactory::getTable('product');
        $table->load($productId);

        if (empty($table->image)) {
            $table->image = $imageName;
            $table->store();
        }
    }

    private function saveCategories(int $productId, array $categoryIds): void
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->delete($db->qn('#__jshopping_products_to_categories'))
            ->where($db->qn('product_id') . ' = ' . $productId);
        $db->setQuery($query)->execute();

        if (!empty($categoryIds)) {
            $query = $db->getQuery(true)
                ->insert($db->qn('#__jshopping_products_to_categories'))
                ->columns([$db->qn('product_id'), $db->qn('category_id'), $db->qn('product_ordering')]);
            foreach ($categoryIds as $ordering => $catId) {
                $query->values((int) $productId . ',' . (int) $catId . ',' . (int) $ordering);
            }
            $db->setQuery($query)->execute();
        }
    }

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }
    }

    public function validateEditData(array $data): void
    {
        
    }
}
