<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

\defined('_JEXEC') or die;

class ShippingmethodpricecountryModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'shippingmethodpricecountry';
    protected $pkField = 'sh_method_country_id';

    protected function getTable()
    {
        return JSFactory::getTable('ShippingmethodpricecountryTable', 'Joomla\\Component\\Jshopping\\Api\\Table\\');
    }

    public function validateAddData(array $data): void
    {
        foreach (['country_id', 'sh_pr_method_id'] as $field) {
            if (empty($data[$field])) {
                throw new Save('Missing required field: ' . $field, 400);
            }
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['sh_method_country_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
