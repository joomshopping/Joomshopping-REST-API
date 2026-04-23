<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

\defined('_JEXEC') or die;

class ProductsvideoModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productvideo';
    protected $pkField = 'video_id';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['video_name'])) return null;
        return $this->findByKeys('#__jshopping_products_videos', 'video_id',
            ['product_id' => $data['product_id'], 'video_name' => $data['video_name']]);
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['video_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $path = JSFactory::getConfig()->video_product_path;
        if (!empty($data['video_preview.base64'])) {
            $data['video_preview'] = $this->saveFileByBase64($data['video_preview.base64'], $path, $data['video_preview'] ?? null, 'jpg');
            unset($data['video_preview.base64']);
        }
        if (!empty($data['video_preview.url'])) {
            $data['video_preview'] = $this->saveFileByUrl($data['video_preview.url'], $path, $data['video_preview'] ?? null, 'jpg');
            unset($data['video_preview.url']);
        }
        return parent::saveItem($data);
    }
}
