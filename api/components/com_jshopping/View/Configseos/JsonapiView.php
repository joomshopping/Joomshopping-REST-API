<?php
namespace Joomla\Component\Jshopping\Api\View\Configseos;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'alias', 'ordering'];
    protected $fieldsToRenderList = ['id', 'alias', 'ordering'];
}
