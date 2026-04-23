<?php
namespace Joomla\Component\Jshopping\Api\View\Configstatictexts;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'alias', 'use_for_return_policy'];
    protected $fieldsToRenderList = ['id', 'alias', 'use_for_return_policy'];
}
