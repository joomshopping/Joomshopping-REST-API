<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductsModel extends ListModel
{
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'product_id', 'p.product_id',
                'product_price', 'p.product_price',
                'product_date_added', 'p.product_date_added',
                'hits', 'p.hits',
                'average_rating', 'p.average_rating',
            ];
        }

        parent::__construct($config, $factory);
    }    

    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $category   = $this->getState('filter.category');
        $ordering = $this->getState('list.ordering', 'p.product_id');
        if (!\in_array($ordering, $this->filter_fields)) {
            $ordering = 'p.product_id';
        }

        $direction = strtoupper($this->getState('list.direction', 'ASC'));
        if (!\in_array($direction, ['ASC', 'DESC'])) {
            $direction = 'ASC';
        }
        $display = $this->getState('list.display');
        $fields = [
            $db->qn('p.product_id'),
            $db->qn('access'),
            $db->qn($lang->get('name'), 'name'),
            $db->qn($lang->get('alias'), 'alias'),
            $db->qn($lang->get('short_description'), 'short_description'),
            $db->qn('parent_id'),
            $db->qn('product_ean'),
            $db->qn('manufacturer_code'),
            $db->qn('real_ean'),
            $db->qn('product_quantity'),
            $db->qn('unlimited'),
            $db->qn('product_availability'),
            $db->qn('product_date_added'),
            $db->qn('date_modify'),
            $db->qn('product_publish'),
            $db->qn('product_tax_id'),
            $db->qn('currency_id'),
            $db->qn('product_template'),
            $db->qn('product_url'),
            $db->qn('product_old_price'),
            $db->qn('product_buy_price'),
            $db->qn('product_price'),
            $db->qn('min_price'),
            $db->qn('different_prices'),
            $db->qn('product_weight'),
            $db->qn('image'),
            $db->qn('product_manufacturer_id'),
            $db->qn('product_is_add_price'),
            $db->qn('add_price_unit_id'),
            $db->qn('average_rating'),
            $db->qn('reviews_count'),
            $db->qn('delivery_times_id'),
            $db->qn('hits'),
            $db->qn('weight_volume_units'),
            $db->qn('basic_price_unit_id'),
            $db->qn('label_id'),
            $db->qn('vendor_id'),
            $db->qn('main_category_id'),                
            $db->qn($lang->get('description'), 'description'),
            $db->qn($lang->get('meta_title'), 'meta_title'),
            $db->qn($lang->get('meta_description'), 'meta_description'),
            $db->qn($lang->get('meta_keyword'), 'meta_keyword'),
        ];
        if ($display=='short') {
            $fields = [
                $db->qn('p.product_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn($lang->get('alias'), 'alias'),
                $db->qn($lang->get('short_description'), 'short_description'),                
                $db->qn('product_ean'),
                $db->qn('manufacturer_code'),
                $db->qn('real_ean'),
                $db->qn('product_quantity'),
                $db->qn('unlimited'),
                $db->qn('product_availability'),
                $db->qn('product_date_added'),
                $db->qn('date_modify'),
                $db->qn('product_publish'),                
                $db->qn('product_price'),
                $db->qn('min_price'),                
                $db->qn('product_weight'),
                $db->qn('image'),
                $db->qn('product_manufacturer_id'),                                
                $db->qn('hits'),                
                $db->qn('label_id'),
                $db->qn('vendor_id'),
                $db->qn('main_category_id')                
            ];
        }

        $query = $db->getQuery(true)
            ->select($fields)
            ->from($db->qn('#__jshopping_products', 'p'));
            
        $query->order($db->escape($ordering) . ' ' . $db->escape($direction));

        if ($category) {
            $query
                ->leftJoin($db->qn('#__jshopping_products_to_categories', 'c2') . ' ON ' . $db->qn('c2.product_id') . ' = ' . $db->qn('p.product_id'))
                ->where($db->qn('c2.category_id') . ' = ' . (int) $category);
        }
        return $query;
    }
}
