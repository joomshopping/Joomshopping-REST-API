<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CategoriesController extends BaseController
{
    protected $contentType = 'categories';
    protected $default_view = 'categories';
    protected $item_model = 'Category';
    protected $pkField = 'category_id';
    protected $multiLang = 1;
}
