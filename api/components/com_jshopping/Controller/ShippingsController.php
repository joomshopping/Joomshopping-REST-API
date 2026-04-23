<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ShippingsController extends BaseController
{
    protected $contentType = 'shippings';
    protected $default_view = 'shippings';
    protected $item_model = 'Shipping';
    protected $pkField = 'shipping_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name', 'alias'];
}
