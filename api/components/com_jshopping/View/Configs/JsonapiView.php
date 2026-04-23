<?php
namespace Joomla\Component\Jshopping\Api\View\Configs;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'config_id', 'key', 'value',
    ];

    protected $fieldsToRenderList = [
        'id', 'config_id', 'key', 'value',
    ];
}
