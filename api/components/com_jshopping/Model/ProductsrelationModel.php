<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

\defined('_JEXEC') or die;

class ProductsrelationModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productrelation';
    protected $pkField = 'id';

    protected function getTable() {
        return JSFactory::getTable($this->table.'Table', 'Joomla\\Component\\Jshopping\\Api\\Table\\');
    }

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id'])) return null;
        return $this->findByKeys('#__jshopping_products_relations', 'id', [
            'product_id'          => $data['product_id'],
            'product_related_id'  => $data['product_related_id']  ?? 0,
        ]);
    }

    public function validateAddData(array $data): void
    {
        foreach (['product_id', 'product_related_id'] as $field) {
            if (empty($data[$field])) {
                throw new Save('Missing required field: ' . $field, 400);
            }
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
