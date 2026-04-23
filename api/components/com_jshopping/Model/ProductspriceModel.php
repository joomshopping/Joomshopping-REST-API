<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ProductspriceModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productprice';
    protected $pkField = 'price_id';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id'])) return null;
        return $this->findByKeys('#__jshopping_products_prices', 'price_id', [
            'product_id'              => $data['product_id'],
            'product_quantity_start'  => $data['product_quantity_start']  ?? 0,
            'product_quantity_finish' => $data['product_quantity_finish'] ?? 0,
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
        unset($data['price_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
