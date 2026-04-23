<?php
namespace Joomla\Component\Jshopping\Api\View\Products;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Database\DatabaseInterface;
use Joomla\Component\Jshopping\Api\Serializer\ProductsSerializer;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'parent_id', 'name', 'alias', 'short_description', 'description',
        'meta_title', 'meta_description', 'meta_keyword',
        'product_publish', 'product_price', 'product_old_price', 'product_buy_price', 'min_price',
        'product_quantity', 'unlimited', 'product_availability',
        'product_weight', 'weight_volume_units',
        'product_ean', 'manufacturer_code', 'real_ean',
        'product_manufacturer_id', 'main_category_id',
        'product_tax_id', 'currency_id', 'different_prices',
        'product_is_add_price', 'add_price_unit_id', 'basic_price_unit_id',
        'label_id', 'vendor_id', 'delivery_times_id',
        'product_template', 'product_url', 'image',
        'average_rating', 'reviews_count', 'hits',
        'product_date_added', 'date_modify', 'access',
        'ordering',
        'categories', 'images', 'attrs', 'attr2s', 'files', 'freeattrs', 'options', 'prices', 'relations', 'videos',
        'fields',
    ];

    protected $fieldsToRenderList = [
        'id', 'parent_id', 'name', 'alias', 'short_description', 'description',
        'meta_title', 'meta_description', 'meta_keyword',
        'product_publish', 'product_price', 'product_old_price', 'product_buy_price', 'min_price',
        'product_quantity', 'unlimited', 'product_availability',
        'product_weight', 'weight_volume_units',
        'product_ean', 'manufacturer_code', 'real_ean',
        'product_manufacturer_id', 'main_category_id',
        'product_tax_id', 'currency_id', 'different_prices',
        'product_is_add_price', 'add_price_unit_id', 'basic_price_unit_id',
        'label_id', 'vendor_id', 'delivery_times_id',
        'product_template', 'product_url', 'image',
        'average_rating', 'reviews_count', 'hits',
        'product_date_added', 'date_modify', 'access',
        'ordering',
        'categories'
    ];

    protected $relationship = [        
    ];

    public function __construct($config = [])
    {
        // if (\array_key_exists('contentType', $config)) {
        //     $this->serializer = new ProductsSerializer($config['contentType']);
        // }

        parent::__construct($config);
    }

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        $lang     = JSFactory::getLang();
        $item->id = $item->product_id;
        $display  = $this->getModel()->getState('list.display');

        if (!isset($item->name)) {
            $nameField  = $lang->get('name');
            $item->name = $item->$nameField ?? '';
        }
        if (!isset($item->alias)) {
            $item->alias = $item->{$lang->get('alias')} ?? '';
        }
        if (!isset($item->short_description)) {
            $item->short_description = $item->{$lang->get('short_description')} ?? '';
        }
        if (!isset($item->description) && $display != 'short') {
            $item->description = $item->{$lang->get('description')} ?? '';
        }
        if (!isset($item->meta_title) && $display != 'short') {
            $item->meta_title = $item->{$lang->get('meta_title')} ?? '';
        }
        if (!isset($item->meta_description) && $display != 'short') {
            $item->meta_description = $item->{$lang->get('meta_description')} ?? '';
        }
        if (!isset($item->meta_keyword) && $display != 'short') {
            $item->meta_keyword = $item->{$lang->get('meta_keyword')} ?? '';
        }

        if ($display != 'short') {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $id = $item->product_id;

            $item->categories = $this->getCategoryIds($id);
            $item->images     = $this->loadRelated($db, '#__jshopping_products_images',    $id, 'image_id',        ['image_name', 'name', 'title', 'ordering', 'attrs']);
            $item->attrs      = $this->loadRelated($db, '#__jshopping_products_attr',       $id, 'product_attr_id', ['buy_price', 'price', 'old_price', 'count', 'ean', 'manufacturer_code', 'real_ean', 'weight', 'weight_volume_units', 'ext_attribute_product_id']);
            $item->attr2s     = $this->loadRelated($db, '#__jshopping_products_attr2',      $id, 'id',             ['attr_id', 'attr_value_id', 'price_mod', 'addprice']);
            $item->files      = $this->loadRelated($db, '#__jshopping_products_files',      $id, 'id',             ['demo', 'demo_descr', 'file', 'file_descr', 'ordering']);
            $item->freeattrs  = $this->loadRelated($db, '#__jshopping_products_free_attr',  $id, 'id',             ['attr_id']);
            $item->options    = $this->loadRelated($db, '#__jshopping_products_option',     $id, 'id',             ['key', 'value']);
            $item->prices     = $this->loadRelated($db, '#__jshopping_products_prices',     $id, 'price_id',       ['discount', 'product_quantity_start', 'product_quantity_finish']);
            $item->relations  = $this->loadRelated($db, '#__jshopping_products_relations',  $id, 'id',             ['product_related_id']);
            $item->videos     = $this->loadRelated($db, '#__jshopping_products_videos',     $id, 'video_id',       ['video_name', 'video_code', 'video_preview']);
            $item->fields     = $this->loadProductFields($db, $id);
        }

        return $item;
    }

    protected function loadRelated($db, string $table, int $productId, string $pkField, array $fields): array
    {
        $cols  = array_merge([$db->qn($pkField, 'id')], array_map([$db, 'qn'], $fields));
        $query = $db->getQuery(true)
            ->select($cols)
            ->from($db->qn($table))
            ->where($db->qn('product_id') . ' = ' . $productId);
        $db->setQuery($query);

        return $db->loadObjectList() ?: [];
    }

    protected function loadProductFields($db, int $productId): \stdClass
    {
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_products_to_extra_fields'))
            ->where($db->qn('product_id') . ' = ' . $productId);
        $db->setQuery($query);
        $row = $db->loadAssoc();

        $fields = new \stdClass();
        if ($row) {
            foreach ($row as $key => $value) {
                if (preg_match('/^extra_field_(\d+)$/', $key, $m)) {
                    $fields->{$m[1]} = $value;
                }
            }
        }

        return $fields;
    }

    protected function getCategoryIds(int $productId): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true)
            ->select($db->qn('category_id'))
            ->from($db->qn('#__jshopping_products_to_categories'))
            ->where($db->qn('product_id') . ' = ' . $productId);
        $db->setQuery($query);

        return $db->loadColumn() ?: [];
    }
}
