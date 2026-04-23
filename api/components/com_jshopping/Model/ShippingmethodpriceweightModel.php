<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ShippingmethodpriceweightModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'shippingmethodpriceweight';
    protected $pkField = 'sh_pr_weight_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['sh_pr_method_id'])) {
            throw new Save('Missing required field: sh_pr_method_id', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['sh_pr_weight_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
