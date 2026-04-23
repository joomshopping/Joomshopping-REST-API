<?php
namespace Joomla\Component\Jshopping\Api\View\Orders;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'order_number', 'user_id',
        'order_total', 'order_subtotal', 'order_tax', 'order_tax_ext',
        'order_shipping', 'order_payment', 'order_discount',
        'shipping_tax', 'shipping_tax_ext', 'payment_tax', 'payment_tax_ext',
        'order_package', 'package_tax_ext',
        'currency_code', 'currency_code_iso', 'currency_exchange',
        'order_status', 'order_created', 'order_date', 'invoice_date', 'order_m_date',
        'shipping_method_id', 'delivery_times_id', 'payment_method_id',
        'payment_params', 'payment_params_data', 'shipping_params', 'shipping_params_data',
        'delivery_time', 'delivery_date',
        'coupon_id', 'coupon_free_discount',
        'ip_address', 'order_add_info',
        'title', 'f_name', 'l_name', 'm_name',
        'firma_name', 'client_type', 'client_type_name', 'firma_code', 'tax_number',
        'email', 'birthday', 'street', 'street_nr', 'home', 'apartment',
        'zip', 'city', 'state', 'country', 'phone', 'mobil_phone', 'fax',
        'ext_field_1', 'ext_field_2', 'ext_field_3',
        'd_title', 'd_f_name', 'd_l_name', 'd_m_name', 'd_firma_name',
        'd_email', 'd_birthday', 'd_street', 'd_street_nr', 'd_home', 'd_apartment',
        'd_zip', 'd_city', 'd_state', 'd_country', 'd_phone', 'd_mobil_phone', 'd_fax',
        'd_ext_field_1', 'd_ext_field_2', 'd_ext_field_3',
        'pdf_file', 'order_hash', 'file_hash', 'file_stat_downloads',
        'order_custom_info', 'display_price',
        'vendor_type', 'vendor_id', 'lang', 'transaction', 'product_stock_removed',
    ];

    protected $fieldsToRenderList = [
        'id', 'order_number', 'user_id',
        'order_total', 'order_subtotal', 'order_tax', 'order_tax_ext',
        'order_shipping', 'order_payment', 'order_discount',
        'shipping_tax', 'shipping_tax_ext', 'payment_tax', 'payment_tax_ext',
        'order_package', 'package_tax_ext',
        'currency_code', 'currency_code_iso', 'currency_exchange',
        'order_status', 'order_created', 'order_date', 'invoice_date', 'order_m_date',
        'shipping_method_id', 'delivery_times_id', 'payment_method_id',
        'payment_params', 'payment_params_data', 'shipping_params', 'shipping_params_data',
        'delivery_time', 'delivery_date',
        'coupon_id', 'coupon_free_discount',
        'ip_address', 'order_add_info',
        'title', 'f_name', 'l_name', 'm_name',
        'firma_name', 'client_type', 'client_type_name', 'firma_code', 'tax_number',
        'email', 'birthday', 'street', 'street_nr', 'home', 'apartment',
        'zip', 'city', 'state', 'country', 'phone', 'mobil_phone', 'fax',
        'ext_field_1', 'ext_field_2', 'ext_field_3',
        'd_title', 'd_f_name', 'd_l_name', 'd_m_name', 'd_firma_name',
        'd_email', 'd_birthday', 'd_street', 'd_street_nr', 'd_home', 'd_apartment',
        'd_zip', 'd_city', 'd_state', 'd_country', 'd_phone', 'd_mobil_phone', 'd_fax',
        'd_ext_field_1', 'd_ext_field_2', 'd_ext_field_3',
        'pdf_file', 'order_hash', 'file_hash', 'file_stat_downloads',
        'order_custom_info', 'display_price',
        'vendor_type', 'vendor_id', 'lang', 'transaction', 'product_stock_removed',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->order_id;

        return $item;
    }
}
