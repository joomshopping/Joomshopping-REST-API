<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderitemsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('order_item_id'),
                $db->qn('order_id'),
                $db->qn('product_id'),
                $db->qn('category_id'),
                $db->qn('product_ean'),
                $db->qn('manufacturer_code'),
                $db->qn('real_ean'),
                $db->qn('product_name'),
                $db->qn('product_quantity'),
                $db->qn('product_item_price'),
                $db->qn('product_tax'),
                $db->qn('product_attributes'),
                $db->qn('product_freeattributes'),
                $db->qn('attributes'),
                $db->qn('freeattributes'),
                $db->qn('extra_fields'),
                $db->qn('files'),
                $db->qn('weight'),
                $db->qn('thumb_image'),
                $db->qn('manufacturer'),
                $db->qn('delivery_times_id'),
                $db->qn('vendor_id'),
                $db->qn('basicprice'),
                $db->qn('basicpriceunit'),
                $db->qn('params'),
            ])
            ->from($db->qn('#__jshopping_order_item'))
            ->order($db->qn('order_item_id') . ' ASC');

        return $query;
    }
}
