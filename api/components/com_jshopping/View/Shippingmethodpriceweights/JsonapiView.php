<?php
namespace Joomla\Component\Jshopping\Api\View\Shippingmethodpriceweights;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'sh_pr_weight_id', 'sh_pr_method_id', 'shipping_price', 'shipping_weight_from', 'shipping_weight_to', 'shipping_package_price'];
    protected $fieldsToRenderList = ['id', 'sh_pr_weight_id', 'sh_pr_method_id', 'shipping_price', 'shipping_weight_from', 'shipping_weight_to', 'shipping_package_price'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->sh_pr_weight_id;
        return $item;
    }
}
