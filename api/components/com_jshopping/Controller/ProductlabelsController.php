<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductlabelsController extends BaseController
{
    protected $contentType = 'productlabels';
    protected $default_view = 'productlabels';
    protected $item_model = 'Productlabel';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
