<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UnitsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('qty'),
            ])
            ->from($db->qn('#__jshopping_unit'))
            ->order($db->qn('id') . ' ASC');

        return $query;
    }
}
