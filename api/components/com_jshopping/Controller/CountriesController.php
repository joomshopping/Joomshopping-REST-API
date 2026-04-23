<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CountriesController extends BaseController
{
    protected $contentType = 'countries';
    protected $default_view = 'countries';
    protected $item_model = 'Country';
    protected $pkField = 'country_id';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
