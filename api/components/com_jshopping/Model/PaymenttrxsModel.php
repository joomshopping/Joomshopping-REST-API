<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ListModel;

\defined('_JEXEC') or die;

class PaymenttrxsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        return $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_payment_trx'))
            ->order($db->qn('id') . ' ASC');
    }
}
