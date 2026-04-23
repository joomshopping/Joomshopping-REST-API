<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UnitsController extends BaseController
{
    protected $contentType = 'units';
    protected $default_view = 'units';
    protected $item_model = 'Unit';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
