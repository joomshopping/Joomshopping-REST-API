<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class VendorsController extends BaseController
{
    protected $contentType = 'vendors';
    protected $default_view = 'vendors';
    protected $item_model = 'Vendor';
}
