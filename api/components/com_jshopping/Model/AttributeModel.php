<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AttributeModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'attribut';
    protected $pkField = 'attr_id';
    protected $orderingField = 'attr_ordering';

    public function saveItem(array $data): int
    {        
        $id = parent::saveItem($data);
        if ($this->tableObject->independent == 0){
            $this->tableObject->addNewFieldProductsAttr();
        }
        return $id;
    }

    public function validateAddData(array $data): void
    {
        $lang = JSFactory::getLang();
        $nameField = $lang->get('name');
        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['attr_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }
}
