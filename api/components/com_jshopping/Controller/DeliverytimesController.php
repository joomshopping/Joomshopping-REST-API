<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class DeliverytimesController extends BaseController
{
    protected $contentType = 'deliverytimes';
    protected $default_view = 'deliverytimes';
    protected $item_model = 'Deliverytime';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
