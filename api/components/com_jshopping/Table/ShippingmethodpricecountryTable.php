<?php
namespace Joomla\Component\Jshopping\Api\Table;

use Joomla\Component\Jshopping\Site\Table\ShopbaseTable;

defined('_JEXEC') or die();

class ShippingmethodpricecountryTable extends ShopbaseTable{

    function __construct( &$_db ){
        parent::__construct('#__jshopping_shipping_method_price_countries', 'sh_method_country_id', $_db);
    }
}