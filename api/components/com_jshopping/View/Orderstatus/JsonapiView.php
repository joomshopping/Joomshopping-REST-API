<?php
namespace Joomla\Component\Jshopping\Api\View\Orderstatus;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'name', 'status_code', 'ordering'
    ];

    protected $fieldsToRenderList = [
        'id', 'name', 'status_code', 'ordering'
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang           = JSFactory::getLang();
        $item->id       = $item->status_id;

        if (!isset($item->name)) {
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }

        return $item;
    }
}
