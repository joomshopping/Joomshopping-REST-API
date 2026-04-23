<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrdersModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('order_id'),
                $db->qn('order_number'),
                $db->qn('user_id'),
                $db->qn('order_total'),
                $db->qn('order_subtotal'),
                $db->qn('order_tax'),
                $db->qn('order_tax_ext'),
                $db->qn('order_shipping'),
                $db->qn('order_payment'),
                $db->qn('order_discount'),
                $db->qn('shipping_tax'),
                $db->qn('shipping_tax_ext'),
                $db->qn('payment_tax'),
                $db->qn('payment_tax_ext'),
                $db->qn('order_package'),
                $db->qn('package_tax_ext'),
                $db->qn('currency_code'),
                $db->qn('currency_code_iso'),
                $db->qn('currency_exchange'),
                $db->qn('order_status'),
                $db->qn('order_created'),
                $db->qn('order_date'),
                $db->qn('invoice_date'),
                $db->qn('order_m_date'),
                $db->qn('shipping_method_id'),
                $db->qn('delivery_times_id'),
                $db->qn('payment_method_id'),
                $db->qn('payment_params'),
                $db->qn('payment_params_data'),
                $db->qn('shipping_params'),
                $db->qn('shipping_params_data'),
                $db->qn('delivery_time'),
                $db->qn('delivery_date'),
                $db->qn('coupon_id'),
                $db->qn('coupon_free_discount'),
                $db->qn('ip_address'),
                $db->qn('order_add_info'),
                $db->qn('title'),
                $db->qn('f_name'),
                $db->qn('l_name'),
                $db->qn('m_name'),
                $db->qn('firma_name'),
                $db->qn('client_type'),
                $db->qn('client_type_name'),
                $db->qn('firma_code'),
                $db->qn('tax_number'),
                $db->qn('email'),
                $db->qn('birthday'),
                $db->qn('street'),
                $db->qn('street_nr'),
                $db->qn('home'),
                $db->qn('apartment'),
                $db->qn('zip'),
                $db->qn('city'),
                $db->qn('state'),
                $db->qn('country'),
                $db->qn('phone'),
                $db->qn('mobil_phone'),
                $db->qn('fax'),
                $db->qn('ext_field_1'),
                $db->qn('ext_field_2'),
                $db->qn('ext_field_3'),
                $db->qn('d_title'),
                $db->qn('d_f_name'),
                $db->qn('d_l_name'),
                $db->qn('d_m_name'),
                $db->qn('d_firma_name'),
                $db->qn('d_email'),
                $db->qn('d_birthday'),
                $db->qn('d_street'),
                $db->qn('d_street_nr'),
                $db->qn('d_home'),
                $db->qn('d_apartment'),
                $db->qn('d_zip'),
                $db->qn('d_city'),
                $db->qn('d_state'),
                $db->qn('d_country'),
                $db->qn('d_phone'),
                $db->qn('d_mobil_phone'),
                $db->qn('d_fax'),
                $db->qn('d_ext_field_1'),
                $db->qn('d_ext_field_2'),
                $db->qn('d_ext_field_3'),
                $db->qn('pdf_file'),
                $db->qn('order_hash'),
                $db->qn('file_hash'),
                $db->qn('file_stat_downloads'),
                $db->qn('order_custom_info'),
                $db->qn('display_price'),
                $db->qn('vendor_type'),
                $db->qn('vendor_id'),
                $db->qn('lang'),
                $db->qn('transaction'),
                $db->qn('product_stock_removed'),
            ])
            ->from($db->qn('#__jshopping_orders'))
            ->order($db->qn('order_id') . ' DESC');

        return $query;
    }
}
