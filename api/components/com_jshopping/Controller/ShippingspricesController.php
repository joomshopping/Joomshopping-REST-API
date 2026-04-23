<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ShippingspricesController extends BaseController
{
    protected $contentType = 'shippingsprices';
    protected $default_view = 'shippingsprices';
    protected $item_model = 'Shippingsprice';
    protected $pkField = 'sh_pr_method_id';
}
