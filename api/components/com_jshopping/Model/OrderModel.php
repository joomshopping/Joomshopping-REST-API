<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'order';
    protected $pkField = 'order_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['user_id'])) {
            throw new Save('Missing required field: user_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['order_id']);

        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
