<?php
namespace Joomla\Component\Jshopping\Api\View\Productfields;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['product_id'];
    protected $fieldsToRenderList = ['product_id'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;

        $item->id = $item->product_id;

        // Collect extra_field_N columns into a nested fields object
        $fields = new \stdClass();
        foreach ((array) $item as $key => $value) {
            if (preg_match('/^extra_field_(\d+)$/', $key, $m)) {
                $fields->{$m[1]} = $value;
                unset($item->$key);
            }
        }
        $item->fields = $fields;

        $this->fieldsToRenderItem = ['product_id', 'fields'];
        $this->fieldsToRenderList = ['product_id', 'fields'];

        return $item;
    }
}
