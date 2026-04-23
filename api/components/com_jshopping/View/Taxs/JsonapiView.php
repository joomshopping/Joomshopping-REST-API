<?php
namespace Joomla\Component\Jshopping\Api\View\Taxs;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{    
    protected $fieldsToRenderItem = [
        'id', 'tax_name', 'tax_value', 'ordering'
    ];

    protected $fieldsToRenderList = [
        'id', 'tax_name', 'tax_value', 'ordering'
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->tax_id;
        return $item;
    }
}
