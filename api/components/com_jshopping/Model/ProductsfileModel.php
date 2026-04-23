<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

\defined('_JEXEC') or die;

class ProductsfileModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productfiles';
    protected $pkField = 'id';
    protected $orderingField = 'ordering';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id'])) return null;
        return $this->findByKeys('#__jshopping_products_files', 'id', [
            'product_id' => $data['product_id'],
            'demo'       => $data['demo'] ?? '',
            'file'       => $data['file'] ?? '',
        ]);
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $demoPath  = JSFactory::getConfig()->demo_product_path;
        $filesPath = JSFactory::getConfig()->files_product_path;

        if (!empty($data['demo.base64'])) {
            $data['demo'] = $this->saveFileByBase64($data['demo.base64'], $demoPath, $data['demo'] ?? null, '');
            unset($data['demo.base64']);
        }
        if (!empty($data['demo.url'])) {
            $data['demo'] = $this->saveFileByUrl($data['demo.url'], $demoPath, $data['demo'] ?? null, '');
            unset($data['demo.url']);
        }
        if (!empty($data['file.base64'])) {
            $data['file'] = $this->saveFileByBase64($data['file.base64'], $filesPath, $data['file'] ?? null, '');
            unset($data['file.base64']);
        }
        if (!empty($data['file.url'])) {
            $data['file'] = $this->saveFileByUrl($data['file.url'], $filesPath, $data['file'] ?? null, '');
            unset($data['file.url']);
        }
        return parent::saveItem($data);
    }
}
