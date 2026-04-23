<?php
namespace Joomla\Component\Jshopping\Api\View\Payments;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'description', 'payment_code', 'payment_class', 'scriptname',
        'payment_publish', 'access', 'payment_ordering', 'payment_params', 'payment_type',
        'price', 'price_type', 'tax_id', 'image', 'show_descr_in_email', 'show_bank_in_order', 'order_description',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'description', 'payment_code', 'payment_class', 'scriptname',
        'payment_publish', 'access', 'payment_ordering', 'payment_params', 'payment_type',
        'price', 'price_type', 'tax_id', 'image', 'show_descr_in_email', 'show_bank_in_order', 'order_description',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang     = JSFactory::getLang();
        $item->id = $item->payment_id;

        if (!isset($item->name)) {
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }
        if (!isset($item->description)) {
            $item->description = $item->{$lang->get('description')} ?? '';
        }

        return $item;
    }
}
