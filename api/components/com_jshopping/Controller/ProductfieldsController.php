<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductfieldsController extends BaseController
{
    protected $contentType = 'productfields';
    protected $default_view = 'productfields';
    protected $item_model = 'Productfield';
    protected $pkField = 'product_id';
}
