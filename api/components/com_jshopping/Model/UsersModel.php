<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UsersModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('user_id'),
                $db->qn('usergroup_id'),
                $db->qn('payment_id'),
                $db->qn('shipping_id'),
                $db->qn('u_name'),
                $db->qn('number'),
                $db->qn('title'),
                $db->qn('f_name'),
                $db->qn('l_name'),
                $db->qn('m_name'),
                $db->qn('firma_name'),
                $db->qn('client_type'),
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
                $db->qn('delivery_adress'),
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
                $db->qn('lang'),
            ])
            ->from($db->qn('#__jshopping_users'))
            ->order($db->qn('user_id') . ' ASC');

        return $query;
    }
}
