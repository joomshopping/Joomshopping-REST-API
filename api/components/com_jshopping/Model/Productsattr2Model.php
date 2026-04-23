<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class Productsattr2Model extends BaseModel implements ItemModelInterface
{
    protected $table = 'productattribut2';
    protected $pkField = 'id';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['attr_id']) || empty($data['attr_value_id'])) return null;
        return $this->findByKeys('#__jshopping_products_attr2', 'id', [
            'product_id'    => $data['product_id'],
            'attr_id'       => $data['attr_id'],
            'attr_value_id' => $data['attr_value_id'],
        ]);
    }

    public function validateAddData(array $data): void
    {
        foreach (['product_id', 'attr_id', 'attr_value_id'] as $field) {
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
