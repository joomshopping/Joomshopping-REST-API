<?php
namespace Joomla\Component\Jshopping\Api\View\Productsprices;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'price_id', 'product_id', 'discount', 'product_quantity_start', 'product_quantity_finish'];
    protected $fieldsToRenderList = ['id', 'price_id', 'product_id', 'discount', 'product_quantity_start', 'product_quantity_finish'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->price_id;
        return $item;
    }
}
