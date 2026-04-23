<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributesController extends BaseController
{
    protected $contentType = 'attributes';
    protected $default_view = 'attributes';
    protected $item_model = 'Attribute';
    protected $pkField = 'attr_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
