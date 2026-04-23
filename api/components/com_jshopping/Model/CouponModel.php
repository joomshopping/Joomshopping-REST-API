<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CouponModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'coupon';
    protected $pkField = 'coupon_id';

    public function validateAddData(array $data): void
    {
        if (empty($data['coupon_code'])) {
            throw new Save('Missing required field: coupon_code', 400);
        }        
        if (!isset($data['coupon_value']) || $data['coupon_value'] === '') {
            throw new Save('Missing required field: coupon_value', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['coupon_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
