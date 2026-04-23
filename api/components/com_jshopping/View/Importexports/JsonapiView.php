<?php
namespace Joomla\Component\Jshopping\Api\View\Importexports;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'name', 'alias', 'description', 'params', 'endstart', 'steptime'];
    protected $fieldsToRenderList = ['id', 'name', 'alias', 'description', 'params', 'endstart', 'steptime'];
}
