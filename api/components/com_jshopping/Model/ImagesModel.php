<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Lib\ReadDir;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ImagesModel extends ListModel
{
    protected $skipFiles = ['.htaccess', 'noimage.jpg', 'noimage.gif'];

    protected function getListImages($start = 0, $limit = 0)
    {
        $filter = $this->getFilter();
        $dir = new ReadDir($filter['folder']);
        $files = $dir->getFiles($filter['filter'], $filter['prefix']);
        $files = array_values(array_filter($files, fn($v) => !\in_array($v, $this->skipFiles)));
        $items = [];
        foreach($files as $k=>$v) {
            $items[] = (object)['id' => $k, 'name' => $v];
        }
        if ($start || $limit) {
            $items = array_slice($items, (int) $start, $limit > 0 ? (int) $limit : null);
        }
        return $items;
    }

    protected function getListImagesCount() {
        $filter = $this->getFilter();
        $dir = new ReadDir($filter['folder']);
        $files = $dir->getFiles($filter['filter'], $filter['prefix']);
        $files = array_filter($files, fn($v) => !\in_array($v, $this->skipFiles));
        return count($files);
    }

    protected function getFilter() {
        $display = $this->getState('list.display', '');
        $jshopConfig = JSFactory::getConfig();
        if ($display == 'product' || $display == '') {
            $fodler = $jshopConfig->image_product_path;
            $prefix = 'thumb_';
        }
        if ($display == 'category') {
            $fodler = $jshopConfig->image_category_path;
        }
        if ($display == 'manufacturer') {
            $fodler = $jshopConfig->image_manufs_path;
        }
        if ($display == 'attribute') {
            $fodler = $jshopConfig->image_attributes_path;
        }
        if ($display == 'video') {
            $fodler = $jshopConfig->video_product_path;
        }
        if ($display == 'demofiles') {
            $fodler = $jshopConfig->demo_product_path;
        }
        if ($display == 'salefiles') {
            $fodler = $jshopConfig->files_product_path;
        }
        return [
            'folder' => $fodler ?? $jshopConfig->image_product_path,
            'prefix' => $prefix ?? '',
            'filter' => $filter ?? ''
        ];
    }

    public function getItems()
    {        
        // Get a storage key.
        $store = $this->getStoreId();

        // Try to load the data from internal storage.
        if (isset($this->cache[$store])) {
            return $this->cache[$store];
        }

        try {
            // Load the list items and add the items to the internal cache.
            $this->cache[$store] = $this->getListImages($this->getStart(), $this->getState('list.limit'));
        } catch (\RuntimeException $e) {
            $this->setError($e->getMessage());

            return false;
        }

        return $this->cache[$store];
    }

    public function getTotal()
    {
        // Get a storage key.
        $store = $this->getStoreId('getTotal');

        // Try to load the data from internal storage.
        if (isset($this->cache[$store])) {
            return $this->cache[$store];
        }

        try {
            // Load the total and add the total to the internal cache.
            $this->cache[$store] = (int) $this->getListImagesCount($this->_getListQuery());
        } catch (\RuntimeException $e) {
            $this->setError($e->getMessage());

            return false;
        }

        return $this->cache[$store];
    }
}
