<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductimagesController extends BaseController
{
    protected $contentType = 'productimages';
    protected $default_view = 'productimages';
    protected $item_model = 'Productimage';
    protected $pkField = 'image_id';
    protected $filedsRaw = ['image'];
    
}
