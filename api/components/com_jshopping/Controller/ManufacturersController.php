<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ManufacturersController extends BaseController
{
    protected $contentType = 'manufacturers';
    protected $default_view = 'manufacturers';
    protected $item_model = 'Manufacturer';
    protected $pkField = 'manufacturer_id';
    protected $multiLang = 1;
}
