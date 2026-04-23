<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrdersController extends BaseController
{
    protected $contentType = 'orders';
    protected $default_view = 'orders';
    protected $item_model = 'Order';
    protected $pkField = 'order_id';
}
