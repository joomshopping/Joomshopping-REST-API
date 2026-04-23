<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FieldModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productfield';
    protected $orderingField = 'ordering';

    public function saveItem(array $data): int
    {
        $id = parent::saveItem($data);
        $table = $this->getTable();
        $table->load($id);
        if ($id) {
            if ($this->last_action == 'add'){
                $table->addNewFieldProducts();
            } else {
                $table->updateFieldProducts();
            }
        }
        return $id;
    }

    public function deleteItem(int $pk): void
    {        
        $table = $this->getTable();
        $table->delete($pk);
        $table->deleteFieldProducts();
    }

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        $valid = !empty($data[$nameField])
            || isset($data['type'])
            || isset($data['ordering'])
            || isset($data['publish'])
            || isset($data['allcats']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }

    protected function getNewItemsDafaultFieldDatas($data){
        return ['allcats' => 1, 'cats' => 'a:0:{}'];
    }
}
