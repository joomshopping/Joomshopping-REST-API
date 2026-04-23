<?php
namespace Joomla\Component\Jshopping\Api\Controller;

\defined('_JEXEC') or die;

class ProductspricesController extends BaseController
{
    protected $contentType = 'productsprices';
    protected $default_view = 'productsprices';
    protected $item_model = 'Productsprice';
    protected $pkField = 'price_id';
}
