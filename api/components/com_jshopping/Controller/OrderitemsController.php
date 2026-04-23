<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderitemsController extends BaseController
{
    protected $contentType = 'orderitems';
    protected $default_view = 'orderitems';
    protected $item_model = 'Orderitem';
    protected $pkField = 'order_item_id';
}
