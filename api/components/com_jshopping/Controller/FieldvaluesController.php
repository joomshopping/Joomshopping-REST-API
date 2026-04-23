<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FieldvaluesController extends BaseController
{
    protected $contentType = 'fieldvalues';
    protected $default_view = 'fieldvalues';
    protected $item_model = 'Fieldvalue';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
