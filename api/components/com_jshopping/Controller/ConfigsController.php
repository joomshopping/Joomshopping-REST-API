<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ConfigsController extends BaseController
{
    protected $contentType = 'configs';
    protected $default_view = 'configs';
    protected $item_model = 'Config';
    protected $pkField = 'id';
}
