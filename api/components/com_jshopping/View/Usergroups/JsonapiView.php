<?php
namespace Joomla\Component\Jshopping\Api\View\Usergroups;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'usergroup_name', 'usergroup_discount', 'usergroup_description', 'usergroup_is_default',
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'usergroup_name', 'usergroup_discount', 'usergroup_description', 'usergroup_is_default',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->usergroup_id;
        if (!isset($item->name)) {
            $lang = JSFactory::getLang();
            $item->name = $item->{$lang->get('name')} ?? '';
        }

        return $item;
    }
}
