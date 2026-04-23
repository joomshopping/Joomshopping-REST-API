<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ListModel;

\defined('_JEXEC') or die;

class ProductsattrsModel extends ListModel
{
    protected function getListQuery()
    {
        $product_id = $this->getState('filter.product_id');

        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_products_attr'))
            ->order($db->qn('product_attr_id') . ' ASC');
        
        if ($product_id) {
            $query->where($db->qn('product_id') . ' = ' . (int)$product_id);
        }

        return $query;
    }
}
