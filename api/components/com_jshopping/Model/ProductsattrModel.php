<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ProductsattrModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productattribut';
    protected $pkField = 'product_attr_id';

    protected function prepareSaveData($data) {
        foreach ($data['attrs'] as $attrId => $valueId) {
            $data['attr_' . (int) $attrId] = (int) $valueId;
        }
        return $data;
    }

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['attrs']) || !\is_array($data['attrs'])) return null;
        $keys = ['product_id' => $data['product_id']];
        foreach ($data['attrs'] as $attrId => $valueId) {
            $keys['attr_' . (int) $attrId] = (int) $valueId;
        }
        return $this->findByKeys('#__jshopping_products_attr', 'product_attr_id', $keys);
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
        if (empty($data['attrs']) || !\is_array($data['attrs'])) {
            throw new Save('Missing required field: attrs', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['product_attr_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
