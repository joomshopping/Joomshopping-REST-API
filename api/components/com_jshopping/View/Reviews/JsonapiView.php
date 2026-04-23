<?php
namespace Joomla\Component\Jshopping\Api\View\Reviews;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'product_id', 'user_id', 'user_name', 'user_email', 'mark', 'review', 'time', 'publish', 'ip',
    ];

    protected $fieldsToRenderList = [
        'id', 'product_id', 'user_id', 'user_name', 'user_email', 'mark', 'review', 'time', 'publish', 'ip',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->review_id;

        return $item;
    }
}
