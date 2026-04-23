<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Lib\Ie\File;
use Joomla\Component\Jshopping\Site\Lib\Ie\Image;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class BaseModel extends \Joomla\CMS\MVC\Model\BaseModel
{
    protected $table = '';
    protected $pkField = 'id';
    protected $orderingField = '';
    protected $last_action = null;
    protected $tableObject = null;

    public function getItem($pk = null)
    {
        $pk    = $pk ?? $this->getState($this->getName() . '.id');
        $table = $this->getTable();
        $table->load($pk);
        return $table->{$this->pkField} ? $table : null;
    }

    protected function prepareSaveData($data) {
        return $data;
    }

    public function saveItem(array $data): int
    {
        $data = $this->prepareSaveData($data);
        if (!($data[$this->pkField] ?? 0)) {
            $existingId = $this->findExistingId($data);
            if ($existingId !== null) {
                $data[$this->pkField] = $existingId;
            }
            $defData = $this->getNewItemsDafaultFieldDatas($data);
            $data    = array_merge($defData, $data);
        } else {
            $defData = $this->getEditItemsDafaultFieldDatas($data);
            $data    = array_merge($defData, $data);
        }
        $table = $this->getTable();
        if ($this->orderingField && !($data[$this->pkField] ?? 0) && empty($data[$this->orderingField])) {
            $data[$this->orderingField] = $table->getNextOrder();
        }
        if ($data[$this->pkField] ?? 0) {
            $this->last_action = 'edit';
        } else {
            $this->last_action = 'add';
        }
        if (!$table->save($data)) {
            throw new Save('Error save ' . $table->getError(), 400);
        }
        $this->tableObject = $table;
        return (int) $table->{$this->pkField};
    }

    public function deleteItem(int $pk): void
    {        
        $table = $this->getTable();
        $table->delete($pk);
    }

    public function saveFileByBase64($content, $dir, $name = null, $ext_default = '') {
        try {
            $_bytes = File::getContentBase64ToBytes($content);
        } catch (\Exception $e) {
            throw new Save($e->getMessage(), 400);
        }
        $ext = $_bytes['ext'] ?? $ext_default;        
        if (!empty($name)) {
            $baseName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($name, PATHINFO_FILENAME));
        } else {
            $baseName = md5(uniqid('img', true));
        }
        $_fileName = $baseName . '.' . $ext;
        try {
            $fileName = File::saveFile($dir, $_fileName, $_bytes['bytes']);
        } catch (\Exception $e) {
            throw new Save($e->getMessage(), 400);
        }
        return $fileName;
    }

    public function saveFileByUrl($url, $dir, $name = null, $ext_default = '') {
        try {
            $data = Image::readImage($url);
        } catch (\Exception $e) {
            throw new Save($e->getMessage(), 400);
        }
        if (empty($data['img'])) {
            throw new Save('Error read url '.$url, 400);
        }
        if (!empty($name)) {
            $baseName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($name, PATHINFO_FILENAME));
            $file_ext = pathinfo($data['imgName'], PATHINFO_EXTENSION);
            $ext = $file_ext ? $file_ext : $ext_default;
            $_fileName = $baseName . '.' . $ext;
        } else {
            $_fileName = $data['imgName'];
        }
        
        try {
            $fileName = File::saveFile($dir, $_fileName, $data['img']);
        } catch (\Exception $e) {
            throw new Save($e->getMessage(), 400);
        }
        return $fileName;
    }

    protected function getTable() {
        return JSFactory::getTable($this->table);
    }

    protected function findExistingId(array $data): ?int
    {
        return null;
    }

    protected function getNewItemsDafaultFieldDatas($data){
        return [];
    }

    protected function getEditItemsDafaultFieldDatas($data){
        return [];
    }

    protected function getSimpleList($table, $fields = '*', $order = 'id', $orderDir = 'asc', $limit = 0, $limitstart = 0) {
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $query->select($fields);        
        $query->from($db->qn($table));		
        $query->order($db->qn($order)." ".$orderDir);        
        $db->setQuery($query, $limitstart, $limit);
        return $db->loadObjectList($order); 
    }

    protected function findByKeys(string $table, string $pkField, array $keys): ?int
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select($db->qn($pkField))
            ->from($db->qn($table));
        foreach ($keys as $col => $val) {
            $query->where($db->qn($col) . ' = ' . $db->quote($val));
        }
        $db->setQuery($query);
        $result = $db->loadResult();
        return $result !== null ? (int) $result : null;
    }

    protected function getSimpleItem($table, $pkField, $pk) {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true);
        $query->select('*')
              ->from($db->qn($table))
              ->where($db->qn($pkField) . ' = ' . (int) $pk);
        $db->setQuery($query);

        return $db->loadObject();
    }

    protected function getSimpleListCount($table) {
        $db = Factory::getDbo();        
        $query = $db->getQuery(true);
        $query->select('count(*)');        
        $query->from($db->qn($table));		        
        $db->setQuery($query);
        return $db->loadResult();
    }
}
