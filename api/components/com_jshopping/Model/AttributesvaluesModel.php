<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributesvaluesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = $db->getQuery(true)
            ->select([
                $db->qn('value_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('attr_id'),
                $db->qn('value_ordering'),
                $db->qn('publish'),
                $db->qn('image'),
            ])
            ->from($db->qn('#__jshopping_attr_values'))
            ->order($db->qn('value_ordering') . ' ASC');
        return $query;
    }
}
