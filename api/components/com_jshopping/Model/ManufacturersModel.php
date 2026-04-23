<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ManufacturersModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('manufacturer_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn($lang->get('alias'), 'alias'),
                $db->qn($lang->get('short_description'), 'short_description'),
                $db->qn($lang->get('description'), 'description'),
                $db->qn('manufacturer_url'),
                $db->qn('manufacturer_logo'),
                $db->qn('manufacturer_publish'),
                $db->qn('products_page'),
                $db->qn('products_row'),
                $db->qn('ordering'),
                $db->qn('img_alt'),
                $db->qn('img_title'),
            ])
            ->from($db->qn('#__jshopping_manufacturers'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
