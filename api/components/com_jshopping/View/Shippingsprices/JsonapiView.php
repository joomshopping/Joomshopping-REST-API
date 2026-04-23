<?php
namespace Joomla\Component\Jshopping\Api\View\Shippingsprices;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'shipping_method_id', 'shipping_tax_id', 'shipping_stand_price', 'package_tax_id', 'package_stand_price', 'delivery_times_id', 'params',
    ];

    protected $fieldsToRenderList = [
        'id', 'shipping_method_id', 'shipping_tax_id', 'shipping_stand_price', 'package_tax_id', 'package_stand_price', 'delivery_times_id', 'params',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->sh_pr_method_id;

        return $item;
    }
}
