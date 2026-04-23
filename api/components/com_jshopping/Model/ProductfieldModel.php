<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductfieldModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'producttofield';
    protected $pkField = 'product_id';

    public function saveItem(array $data): int
    {
        if (!empty($data['fields']) && is_array($data['fields'])) {
            foreach ($data['fields'] as $fieldId => $value) {
                $data['extra_field_' . (int) $fieldId] = $value;
            }
            unset($data['fields']);
        }        
        $table = $this->getTable();        
        $this->last_action = 'edit';        
        $table->save($data);
        return (int) $table->{$this->pkField};        
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
        if (empty($data['fields']) || !is_array($data['fields'])) {
            throw new Save('Missing required field: fields', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        if (empty($data['fields']) || !is_array($data['fields'])) {
            throw new Save('Missing required field: fields', 400);
        }
    }
}
