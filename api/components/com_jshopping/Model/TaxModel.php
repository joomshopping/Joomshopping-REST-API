<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class TaxModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'tax';
    protected $pkField = 'tax_id';
    protected $orderingField = 'ordering';

    public static function getFirstId(): int
    {
        $db = Factory::getDbo();
        $db->setQuery('SELECT ' . $db->qn('tax_id') . ' FROM ' . $db->qn('#__jshopping_taxes') . ' ORDER BY ' . $db->qn('ordering') . ' ASC LIMIT 1');
        return (int) $db->loadResult();
    }

    public function validateAddData(array $data): void
    {
        $required = ['tax_name', 'tax_value'];
        $missing  = [];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                $missing[] = $field;
            }
        }

        if ($missing) {
            throw new Save('Missing required fields: ' . implode(', ', $missing), 400);
        }
    }

    public function validateEditData(array $data): void 
    {
        $requiredOne = ['tax_name', 'tax_value'];
        $valid = 0;
        foreach ($requiredOne as $field) {
            if (isset($data[$field]) && $data[$field]) {
                $valid = 1;
            }
        }
        if (!$valid) {
            throw new Save('Missing fields: ' . implode(', ', $requiredOne), 400);
        }
    }
}
