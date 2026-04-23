<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class PaymenttrxdataModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'paymenttrxdata';
    protected $pkField = 'id';

    public function validateAddData(array $data): void
    {
        foreach (['trx_id', 'order_id', 'key'] as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                throw new Save('Missing required field: ' . $field, 400);
            }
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
