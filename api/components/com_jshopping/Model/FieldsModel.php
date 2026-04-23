<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FieldsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('type'),
                $db->qn('multilist'),
                $db->qn('group'),
                $db->qn('ordering'),
                $db->qn('publish'),
                $db->qn('allcats'),
                $db->qn('cats'),
            ])
            ->from($db->qn('#__jshopping_products_extra_fields'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
