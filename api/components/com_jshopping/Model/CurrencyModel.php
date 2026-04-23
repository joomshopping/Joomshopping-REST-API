<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CurrencyModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'currency';
    protected $pkField = 'currency_id';
    protected $orderingField = 'currency_ordering';

    public static function getFirstId(): int
    {
        $db = Factory::getDbo();
        $db->setQuery('SELECT ' . $db->qn('currency_id') . ' FROM ' . $db->qn('#__jshopping_currencies') . ' ORDER BY ' . $db->qn('currency_ordering') . ' ASC LIMIT 1');
        return (int) $db->loadResult();
    }

    public function validateAddData(array $data): void
    {
        $required = ['currency_name', 'currency_code'];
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
        unset($data['currency_id']);

        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
