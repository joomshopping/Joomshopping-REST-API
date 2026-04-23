<?php
namespace Joomla\Component\Jshopping\Api\View\Shippings;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'description', 'alias', 'published', 'access', 'payments', 'image', 'ordering', 'params',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'description', 'alias', 'published', 'access', 'payments', 'image', 'ordering', 'params',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang     = JSFactory::getLang();
        $item->id = $item->shipping_id;

        if (!isset($item->name)) {
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }
        if (!isset($item->description)) {
            $item->description = $item->{$lang->get('description')} ?? '';
        }

        return $item;
    }
}
