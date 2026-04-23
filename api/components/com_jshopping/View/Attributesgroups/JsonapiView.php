<?php
namespace Joomla\Component\Jshopping\Api\View\Attributesgroups;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'ordering',
    ];
    protected $fieldsToRenderList = [
        'id', 'name', 'ordering',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        if (!isset($item->name)) {
            $lang = JSFactory::getLang();
            $item->name = $item->{$lang->get('name')} ?? '';
        }
        return $item;
    }
}
