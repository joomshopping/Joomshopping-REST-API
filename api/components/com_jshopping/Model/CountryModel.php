<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CountryModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'country';
    protected $pkField = 'country_id';
    protected $orderingField = 'ordering';

    public function validateAddData(array $data): void
    {
        $lang = JSFactory::getLang();
        $nameField = $lang->get('name');
        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }
        if (empty($data['country_code'])) {
            throw new Save('Missing required field: country_code', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['country_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
