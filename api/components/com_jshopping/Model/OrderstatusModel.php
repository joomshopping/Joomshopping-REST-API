<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderstatusModel extends ListModel implements ItemModelInterface
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('status_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('status_code'),
                $db->qn('ordering'),
            ])
            ->from($db->qn('#__jshopping_order_status'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }

    public function getItem($pk = null)
    {
        $pk    = $pk ?? $this->getState($this->getName() . '.id');
        $table = JSFactory::getTable('orderstatus');
        $table->load($pk);
        return $table->status_id ? $table : null;
    }

    public function saveItem(array $data): int
    {
        $table = JSFactory::getTable('orderstatus');
        $table->save($data);
        return (int) $table->status_id;
    }

    public function deleteItem(int $pk): void
    {
        $table = JSFactory::getTable('orderstatus');
        $table->delete($pk);
    }

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }

        if (empty($data['status_code'])) {
            throw new Save('Missing required field: status_code', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        $valid = !empty($data[$nameField])
            || isset($data['status_code'])
            || isset($data['ordering']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
