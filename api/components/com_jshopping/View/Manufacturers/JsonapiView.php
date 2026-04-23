<?php
namespace Joomla\Component\Jshopping\Api\View\Manufacturers;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'alias', 'short_description', 'description', 'manufacturer_url', 'manufacturer_logo', 'manufacturer_publish', 'products_page', 'products_row', 'ordering', 'img_alt', 'img_title',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'alias', 'short_description', 'description', 'manufacturer_url', 'manufacturer_logo', 'manufacturer_publish', 'ordering'
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang     = JSFactory::getLang();
        $item->id = $item->manufacturer_id;

        if (!isset($item->name)) {            
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }
        if (!isset($item->alias)) {
            $item->alias = $item->{$lang->get('alias')} ?? '';
        }
        if (!isset($item->short_description)) {
            $item->short_description = $item->{$lang->get('short_description')} ?? '';
        }
        if (!isset($item->description)) {
            $item->description = $item->{$lang->get('description')} ?? '';
        }

        return $item;
    }
}
