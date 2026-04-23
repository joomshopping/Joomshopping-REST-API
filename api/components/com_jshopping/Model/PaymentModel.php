<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class PaymentModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'paymentmethod';
    protected $pkField = 'payment_id';
    protected $orderingField = 'payment_ordering';

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }

        if (empty($data['payment_code'])) {
            throw new Save('Missing required field: payment_code', 400);
        }
        if (empty($data['payment_class'])) {
            throw new Save('Missing required field: payment_class', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        $valid = !empty($data[$nameField])
            || isset($data['payment_code'])
            || isset($data['payment_publish'])
            || isset($data['payment_ordering'])
            || isset($data['payment_type']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
