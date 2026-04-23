<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UserModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'usershop';
    protected $pkField = 'user_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['user_id'])) {
            throw new Save('Missing required field: user_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['user_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
