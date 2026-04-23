<?php
namespace Joomla\Component\Jshopping\Api\View\Languages;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'language', 'name', 'publish', 'ordering',
    ];

    protected $fieldsToRenderList = [
        'id', 'language', 'name', 'publish', 'ordering',
    ];
}
