<?php
namespace Joomla\Component\Jshopping\Api\View\Addons;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'alias', 'name', 'key', 'usekey', 'version', 'uninstall', 'params', 'publish', 'config',
    ];

    protected $fieldsToRenderList = [
        'id', 'alias', 'name', 'key', 'usekey', 'version', 'uninstall', 'params', 'publish', 'config',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        // Unserialize params and config for JSON output
        if (!empty($item->params) && \is_string($item->params)) {
            $item->params = @unserialize($item->params) ?: $item->params;
        }

        if (!empty($item->config) && \is_string($item->config)) {
            $item->config = @unserialize($item->config) ?: $item->config;
        }

        return $item;
    }
}
