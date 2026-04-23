<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ShippingspricesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('sh_pr_method_id'),
                $db->qn('shipping_method_id'),
                $db->qn('shipping_tax_id'),
                $db->qn('shipping_stand_price'),
                $db->qn('package_tax_id'),
                $db->qn('package_stand_price'),
                $db->qn('delivery_times_id'),
                $db->qn('params'),
            ])
            ->from($db->qn('#__jshopping_shipping_method_price'))
            ->order($db->qn('sh_pr_method_id') . ' ASC');

        return $query;
    }
}
