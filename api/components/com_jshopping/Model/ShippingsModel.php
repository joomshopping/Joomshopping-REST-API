<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ShippingsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('shipping_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn($lang->get('description'), 'description'),
                $db->qn('alias'),
                $db->qn('published'),
                $db->qn('access'),
                $db->qn('payments'),
                $db->qn('image'),
                $db->qn('ordering'),
                $db->qn('params'),
            ])
            ->from($db->qn('#__jshopping_shipping_method'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
