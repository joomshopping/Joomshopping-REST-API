<?php
namespace Joomla\Component\Jshopping\Api\View\Attributes;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'attr_type', 'attr_ordering', 'independent', 'allcats', 'cats', 'group', 'publish', 'required',
    ];
    protected $fieldsToRenderList = [
        'id', 'name', 'attr_type', 'attr_ordering', 'independent', 'allcats', 'cats', 'group', 'publish', 'required',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->attr_id;
        if (!isset($item->name)) {
            $lang = JSFactory::getLang();
            $item->name = $item->{$lang->get('name')} ?? '';
        }
        return $item;
    }
}
