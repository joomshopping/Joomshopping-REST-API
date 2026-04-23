<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderstatusController extends BaseController
{
    protected $contentType = 'orderstatus';
    protected $default_view = 'orderstatus';
    protected $item_model = 'Orderstatus';
    protected $pkField = 'status_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
