<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class OrderitemModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'orderitem';
    protected $pkField = 'order_item_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['order_id'])) {
            throw new Save('Missing required field: order_id', 400);
        }

        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['order_item_id']);

        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
