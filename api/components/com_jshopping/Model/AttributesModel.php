<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = $db->getQuery(true)
            ->select([
                $db->qn('attr_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('attr_type'),
                $db->qn('attr_ordering'),
                $db->qn('independent'),
                $db->qn('allcats'),
                $db->qn('cats'),
                $db->qn('group'),
                $db->qn('publish'),
                $db->qn('required'),
            ])
            ->from($db->qn('#__jshopping_attr'))
            ->order($db->qn('attr_ordering') . ' ASC');
        return $query;
    }
}
