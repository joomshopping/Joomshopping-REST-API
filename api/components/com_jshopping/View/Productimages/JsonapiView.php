<?php
namespace Joomla\Component\Jshopping\Api\View\Productimages;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'product_id', 'image_name', 'name', 'title', 'ordering', 'attrs',
    ];

    protected $fieldsToRenderList = [
        'id', 'product_id', 'image_name', 'name', 'title', 'ordering', 'attrs',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->image_id;

        return $item;
    }
}
