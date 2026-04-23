<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class PaymentsController extends BaseController
{
    protected $contentType = 'payments';
    protected $default_view = 'payments';
    protected $item_model = 'Payment';
    protected $pkField = 'payment_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
