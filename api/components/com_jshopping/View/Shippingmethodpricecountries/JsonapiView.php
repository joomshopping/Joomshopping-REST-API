<?php
namespace Joomla\Component\Jshopping\Api\View\Shippingmethodpricecountries;

use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

\defined('_JEXEC') or die;

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = ['id', 'sh_method_country_id', 'country_id', 'sh_pr_method_id'];
    protected $fieldsToRenderList = ['id', 'sh_method_country_id', 'country_id', 'sh_pr_method_id'];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $item->id = $item->sh_method_country_id;
        return $item;
    }
}
