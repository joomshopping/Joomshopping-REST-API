<?php
namespace Joomla\Component\Jshopping\Api\View\Update;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'result',
    ];

    protected $fieldsToRenderList = [        
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        return $item;
    }
}
