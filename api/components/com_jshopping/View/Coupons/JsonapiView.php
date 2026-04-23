<?php
namespace Joomla\Component\Jshopping\Api\View\Coupons;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'coupon_code', 'coupon_type', 'coupon_value', 'tax_id', 'used', 'for_user_id', 'coupon_start_date', 'coupon_expire_date', 'finished_after_used', 'coupon_publish',
    ];
    protected $fieldsToRenderList = [
        'id', 'coupon_code', 'coupon_type', 'coupon_value', 'tax_id', 'used', 'for_user_id', 'coupon_start_date', 'coupon_expire_date', 'finished_after_used', 'coupon_publish',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->coupon_id;
        return $item;
    }
}
