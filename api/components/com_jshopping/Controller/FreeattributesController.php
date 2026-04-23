<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FreeattributesController extends BaseController
{
    protected $contentType = 'freeattributes';
    protected $default_view = 'freeattributes';
    protected $item_model = 'Freeattribute';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
