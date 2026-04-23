<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UsergroupModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'usergroup';
    protected $pkField = 'usergroup_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['usergroup_name'])) {
            throw new Save('Missing required field: usergroup_name', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['usergroup_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
