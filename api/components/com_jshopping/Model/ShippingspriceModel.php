<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ShippingspriceModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'shippingmethodprice';
    protected $pkField = 'sh_pr_method_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['shipping_method_id'])) {
            throw new Save('Missing required field: shipping_method_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['sh_pr_method_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
