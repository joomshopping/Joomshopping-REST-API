<?php
namespace Joomla\Component\Jshopping\Api\View\Currencies;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'currency_name', 'currency_code', 'currency_code_iso', 'currency_code_num', 'currency_value', 'currency_publish', 'currency_ordering',
    ];

    protected $fieldsToRenderList = [
        'id', 'currency_name', 'currency_code', 'currency_code_iso', 'currency_code_num', 'currency_value', 'currency_publish', 'currency_ordering',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->currency_id;
        return $item;
    }
}
