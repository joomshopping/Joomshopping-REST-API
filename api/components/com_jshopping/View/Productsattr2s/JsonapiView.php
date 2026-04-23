<?php
namespace Joomla\Component\Jshopping\Api\View\Productsattr2s;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'product_id', 'attr_id', 'attr_value_id', 'price_mod', 'addprice'];
    protected $fieldsToRenderList = ['id', 'product_id', 'attr_id', 'attr_value_id', 'price_mod', 'addprice'];
}
