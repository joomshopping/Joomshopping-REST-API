<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UsergroupsController extends BaseController
{
    protected $contentType = 'usergroups';
    protected $default_view = 'usergroups';
    protected $item_model = 'Usergroup';
    protected $pkField = 'usergroup_id';
}
