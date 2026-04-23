<?php
namespace Joomla\Component\Jshopping\Api\View\Paymenttrxs;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'order_id', 'transaction', 'rescode', 'status_id', 'date'];
    protected $fieldsToRenderList = ['id', 'order_id', 'transaction', 'rescode', 'status_id', 'date'];
}
