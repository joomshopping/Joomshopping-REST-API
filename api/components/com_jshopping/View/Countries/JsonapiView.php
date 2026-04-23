<?php
namespace Joomla\Component\Jshopping\Api\View\Countries;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'country_publish', 'ordering', 'country_code', 'country_code_2',
    ];
    protected $fieldsToRenderList = [
        'id', 'name', 'country_publish', 'ordering', 'country_code', 'country_code_2',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->country_id;
        if (!isset($item->name)) {
            $lang = JSFactory::getLang();
            $item->name = $item->{$lang->get('name')} ?? '';
        }
        return $item;
    }
}
