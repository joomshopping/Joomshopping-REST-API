<?php
namespace Joomla\Component\Jshopping\Api\View\Productsrelations;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'product_id', 'product_related_id'];
    protected $fieldsToRenderList = ['id', 'product_id', 'product_related_id'];
}
