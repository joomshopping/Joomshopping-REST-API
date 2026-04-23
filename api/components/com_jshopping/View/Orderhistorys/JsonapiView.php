<?php
namespace Joomla\Component\Jshopping\Api\View\Orderhistorys;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'order_history_id', 'order_id', 'order_status_id', 'status_date_added', 'customer_notify', 'comments', 'include_comment'];
    protected $fieldsToRenderList = ['id', 'order_history_id', 'order_id', 'order_status_id', 'status_date_added', 'customer_notify', 'comments', 'include_comment'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->order_history_id;
        return $item;
    }
}
