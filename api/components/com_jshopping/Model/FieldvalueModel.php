<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FieldvalueModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productfieldvalue';
    protected $orderingField = 'ordering';

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }

        if (empty($data['field_id'])) {
            throw new Save('Missing required field: field_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        $valid = !empty($data[$nameField])
            || isset($data['field_id'])
            || isset($data['ordering'])
            || isset($data['publish']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
