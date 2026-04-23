<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class PaymentsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('payment_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn($lang->get('description'), 'description'),
                $db->qn('payment_code'),
                $db->qn('payment_class'),
                $db->qn('scriptname'),
                $db->qn('payment_publish'),
                $db->qn('access'),
                $db->qn('payment_ordering'),
                $db->qn('payment_params'),
                $db->qn('payment_type'),
                $db->qn('price'),
                $db->qn('price_type'),
                $db->qn('tax_id'),
                $db->qn('image'),
                $db->qn('show_descr_in_email'),
                $db->qn('show_bank_in_order'),
                $db->qn('order_description'),
            ])
            ->from($db->qn('#__jshopping_payment_method'))
            ->order($db->qn('payment_ordering') . ' ASC');

        return $query;
    }
}
