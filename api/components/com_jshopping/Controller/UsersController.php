<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UsersController extends BaseController
{
    protected $contentType = 'users';
    protected $default_view = 'users';
    protected $item_model = 'User';
    protected $pkField = 'user_id';
}
