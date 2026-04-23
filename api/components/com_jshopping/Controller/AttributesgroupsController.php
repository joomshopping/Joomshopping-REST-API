<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributesgroupsController extends BaseController
{
    protected $contentType = 'attributesgroups';
    protected $default_view = 'attributesgroups';
    protected $item_model = 'Attributesgroup';
    protected $multiLang = 1;
    protected $multiLangFields = ['name'];
}
