<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FieldsController extends BaseController
{
    protected $contentType = 'fields';
    protected $default_view = 'fields';
    protected $item_model = 'Field';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
