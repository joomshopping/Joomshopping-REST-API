<?php
namespace Joomla\Component\Jshopping\Api\View\Users;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'usergroup_id', 'payment_id', 'shipping_id',
        'u_name', 'number', 'title', 'f_name', 'l_name', 'm_name',
        'firma_name', 'client_type', 'firma_code', 'tax_number',
        'email', 'birthday', 'street', 'street_nr', 'home', 'apartment',
        'zip', 'city', 'state', 'country', 'phone', 'mobil_phone', 'fax',
        'ext_field_1', 'ext_field_2', 'ext_field_3',
        'delivery_adress',
        'd_title', 'd_f_name', 'd_l_name', 'd_m_name', 'd_firma_name',
        'd_email', 'd_birthday', 'd_street', 'd_street_nr', 'd_home', 'd_apartment',
        'd_zip', 'd_city', 'd_state', 'd_country', 'd_phone', 'd_mobil_phone', 'd_fax',
        'd_ext_field_1', 'd_ext_field_2', 'd_ext_field_3',
        'lang',
    ];

    protected $fieldsToRenderList = [
        'id', 'usergroup_id', 'payment_id', 'shipping_id',
        'u_name', 'number', 'title', 'f_name', 'l_name', 'm_name',
        'firma_name', 'client_type', 'firma_code', 'tax_number',
        'email', 'birthday', 'street', 'street_nr', 'home', 'apartment',
        'zip', 'city', 'state', 'country', 'phone', 'mobil_phone', 'fax',
        'ext_field_1', 'ext_field_2', 'ext_field_3',
        'delivery_adress',
        'd_title', 'd_f_name', 'd_l_name', 'd_m_name', 'd_firma_name',
        'd_email', 'd_birthday', 'd_street', 'd_street_nr', 'd_home', 'd_apartment',
        'd_zip', 'd_city', 'd_state', 'd_country', 'd_phone', 'd_mobil_phone', 'd_fax',
        'd_ext_field_1', 'd_ext_field_2', 'd_ext_field_3',
        'lang',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->user_id;

        return $item;
    }
}
