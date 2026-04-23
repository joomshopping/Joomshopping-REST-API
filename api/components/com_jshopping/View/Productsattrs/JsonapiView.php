<?php
namespace Joomla\Component\Jshopping\Api\View\Productsattrs;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'product_attr_id', 'product_id', 'buy_price', 'price', 'old_price', 'count', 'ean', 'manufacturer_code', 'real_ean', 'weight', 'weight_volume_units', 'ext_attribute_product_id', 'attrs'];
    protected $fieldsToRenderList = ['id', 'product_attr_id', 'product_id', 'buy_price', 'price', 'old_price', 'count', 'ean', 'manufacturer_code', 'real_ean', 'weight', 'weight_volume_units', 'ext_attribute_product_id', 'attrs'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->product_attr_id;

        $fields = new \stdClass();
        foreach ((array) $item as $key => $value) {
            if (preg_match('/^attr_(\d+)$/', $key, $m)) {
                $fields->{$m[1]} = $value;
                unset($item->$key);
            }
        }
        $item->attrs = $fields;

        return $item;
    }
}
