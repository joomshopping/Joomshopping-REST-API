<?php
namespace Joomla\Component\Jshopping\Api\View\Fields;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'type', 'multilist', 'group', 'ordering', 'publish', 'allcats', 'cats',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'type', 'multilist', 'group', 'ordering', 'publish', 'allcats', 'cats',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang = JSFactory::getLang();

        if (!isset($item->name)) {
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }

        return $item;
    }
}
