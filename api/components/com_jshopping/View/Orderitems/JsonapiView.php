<?php
namespace Joomla\Component\Jshopping\Api\View\Orderitems;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'order_id', 'product_id', 'category_id',
        'product_ean', 'manufacturer_code', 'real_ean',
        'product_name', 'product_quantity', 'product_item_price', 'product_tax',
        'product_attributes', 'product_freeattributes',
        'attributes', 'freeattributes', 'extra_fields', 'files',
        'weight', 'thumb_image', 'manufacturer',
        'delivery_times_id', 'vendor_id',
        'basicprice', 'basicpriceunit', 'params',
    ];

    protected $fieldsToRenderList = [
        'id', 'order_id', 'product_id', 'category_id',
        'product_ean', 'manufacturer_code', 'real_ean',
        'product_name', 'product_quantity', 'product_item_price', 'product_tax',
        'product_attributes', 'product_freeattributes',
        'attributes', 'freeattributes', 'extra_fields', 'files',
        'weight', 'thumb_image', 'manufacturer',
        'delivery_times_id', 'vendor_id',
        'basicprice', 'basicpriceunit', 'params',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->order_item_id;

        return $item;
    }
}
