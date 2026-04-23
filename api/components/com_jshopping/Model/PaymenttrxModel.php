<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class PaymenttrxModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'paymenttrx';
    protected $pkField = 'id';

    public function validateAddData(array $data): void
    {
        if (empty($data['order_id'])) {
            throw new Save('Missing required field: order_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
