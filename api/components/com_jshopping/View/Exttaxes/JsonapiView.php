<?php
namespace Joomla\Component\Jshopping\Api\View\Exttaxes;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'tax_id', 'zones', 'tax', 'firma_tax'
    ];

    protected $fieldsToRenderList = [
        'id', 'tax_id', 'zones', 'tax', 'firma_tax'
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        return $item;
    }
}
