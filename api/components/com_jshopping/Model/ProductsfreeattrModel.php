<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductsfreeattrModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productfreeattr';
    protected $pkField = 'id';

    protected function getTable()
    {
        return \Joomla\Component\Jshopping\Site\Lib\JSFactory::getTable('ProductfreeattrTable', 'Joomla\\Component\\Jshopping\\Api\\Table\\');
    }

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['attr_id'])) return null;
        return $this->findByKeys('#__jshopping_products_free_attr', 'id',
            ['product_id' => $data['product_id'], 'attr_id' => $data['attr_id']]);
    }

    public function validateAddData(array $data): void
    {
        $missing = [];
        foreach (['product_id', 'attr_id'] as $field) {
            if (empty($data[$field])) {
                $missing[] = $field;
            }
        }
        if ($missing) {
            throw new Save('Missing required fields: ' . implode(', ', $missing), 400);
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
