<?php
namespace Joomla\Component\Jshopping\Api\View\Productsfiles;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'product_id', 'demo', 'demo_descr', 'file', 'file_descr', 'ordering'];
    protected $fieldsToRenderList = ['id', 'product_id', 'demo', 'demo_descr', 'file', 'file_descr', 'ordering'];
}
