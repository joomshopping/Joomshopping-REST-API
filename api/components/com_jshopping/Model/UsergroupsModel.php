<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UsergroupsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('usergroup_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('usergroup_name'),
                $db->qn('usergroup_discount'),
                $db->qn('usergroup_description'),
                $db->qn('usergroup_is_default'),
            ])
            ->from($db->qn('#__jshopping_usergroups'))
            ->order($db->qn('usergroup_id') . ' ASC');

        return $query;
    }
}
