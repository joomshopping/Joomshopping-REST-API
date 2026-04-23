<?php
namespace Joomla\Component\Jshopping\Api\View\Paymenttrxdatas;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'trx_id', 'order_id', 'key', 'value'];
    protected $fieldsToRenderList = ['id', 'trx_id', 'order_id', 'key', 'value'];
}
