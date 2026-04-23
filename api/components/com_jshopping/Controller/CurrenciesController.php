<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CurrenciesController extends BaseController
{
    protected $contentType = 'currencies';
    protected $default_view = 'currencies';
    protected $item_model = 'Currency';
    protected $pkField = 'currency_id';
}
