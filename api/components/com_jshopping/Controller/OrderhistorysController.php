<?php
namespace Joomla\Component\Jshopping\Api\Controller;

\defined('_JEXEC') or die;

class OrderhistorysController extends BaseController
{
    protected $contentType = 'orderhistorys';
    protected $default_view = 'orderhistorys';
    protected $item_model = 'Orderhistory';
    protected $pkField = 'order_history_id';
}
