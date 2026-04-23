<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class LanguagesController extends BaseController
{
    protected $contentType = 'languages';
    protected $default_view = 'languages';
    protected $item_model = 'Language';
    protected $pkField = 'id';
}
