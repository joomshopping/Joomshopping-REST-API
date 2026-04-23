<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CouponsController extends BaseController
{
    protected $contentType = 'coupons';
    protected $default_view = 'coupons';
    protected $item_model = 'Coupon';
    protected $pkField = 'coupon_id';
}
