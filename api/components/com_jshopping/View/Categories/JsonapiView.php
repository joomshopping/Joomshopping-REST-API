<?php
namespace Joomla\Component\Jshopping\Api\View\Categories;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'category_parent_id', 'category_publish', 'ordering', 'category_image',
        'alias', 'short_description', 'description', 'access', 'category_add_date',
        'category_template', 'products_page', 'products_row', 'product_sorting', 'product_sorting_direction',
        'img_alt', 'img_title', 'meta_title', 'meta_description', 'meta_keyword',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'category_parent_id', 'category_publish', 'ordering', 'category_image',
        'alias', 'short_description', 'description', 'access', 'category_add_date',
        'category_template', 'products_page', 'products_row', 'product_sorting', 'product_sorting_direction',
        'img_alt', 'img_title', 'meta_title', 'meta_description', 'meta_keyword',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang     = JSFactory::getLang();
        $item->id = $item->category_id;

        // Populate name from multilang column if not already set by list query alias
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
        if (!isset($item->meta_title)) {
            $item->meta_title = $item->{$lang->get('meta_title')} ?? '';
        }
        if (!isset($item->meta_description)) {
            $item->meta_description = $item->{$lang->get('meta_description')} ?? '';
        }
        if (!isset($item->meta_keyword)) {
            $item->meta_keyword = $item->{$lang->get('meta_keyword')} ?? '';
        }

        return $item;
    }
}
