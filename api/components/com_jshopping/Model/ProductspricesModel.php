<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ListModel;

\defined('_JEXEC') or die;

class ProductspricesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        return $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_products_prices'))
            ->order($db->qn('price_id') . ' ASC');
    }
}
