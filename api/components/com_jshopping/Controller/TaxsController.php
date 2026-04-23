<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class TaxsController extends BaseController
{
    protected $contentType = 'taxs';
    protected $default_view = 'taxs';
    protected $item_model = 'Tax';
    protected $pkField = 'tax_id';
}
