<?php
namespace Joomla\Component\Jshopping\Api\View\Productsvideos;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'video_id', 'product_id', 'video_name', 'video_code', 'video_preview'];
    protected $fieldsToRenderList = ['id', 'video_id', 'product_id', 'video_name', 'video_code', 'video_preview'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->video_id;
        return $item;
    }
}
