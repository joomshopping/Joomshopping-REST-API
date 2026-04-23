<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributesvaluesController extends BaseController
{
    protected $contentType = 'attributesvalues';
    protected $default_view = 'attributesvalues';
    protected $item_model = 'Attributesvalue';
    protected $pkField = 'value_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
