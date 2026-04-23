<?php

namespace Joomla\Plugin\WebServices\Jshopping\Extension;

use Joomla\CMS\Event\Application\BeforeApiRouteEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Router\Route;

defined('_JEXEC') or die;

final class Jshopping extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeApiRoute' => 'onBeforeApiRoute',
        ];
    }
    
    public function onBeforeApiRoute(BeforeApiRouteEvent $event): void
    {
        $router = $event->getRouter();

        $defaults    = ['component' => 'com_jshopping'];
        $getDefaults = array_merge(['public' => false], $defaults);

        $routes = [
            //new Route(['GET'], 'v1/shop/articles', 'articles.displayList', [], $getDefaults),
            //new Route(['GET'], 'v1/plugins/:id', 'plugins.displayItem', ['id' => '(\d+)'], $getDefaults),
            //new Route(['PATCH'], 'v1/plugins/:id', 'plugins.edit', ['id' => '(\d+)'], $defaults),
            new Route(['POST'], 'v1/shop/update', 'update.add', [], $getDefaults),
            new Route(['GET'], 'v1/shop/images', 'images.displayList', [], $getDefaults),
        ];

        $router->addRoutes($routes);
        
        $router->createCRUDRoutes(
            'v1/shop/taxs',
            'taxs',
            ['component' => 'com_jshopping']
        );
        
        $router->createCRUDRoutes(
            'v1/shop/categories',
            'categories',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/attributes',
            'attributes',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/attributesgroups',
            'attributesgroups',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/attributesvalues',
            'attributesvalues',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/countries',
            'countries',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/coupons',
            'coupons',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/currencies',
            'currencies',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/deliverytimes',
            'deliverytimes',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/exttaxes',
            'exttaxes',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/freeattributes',
            'freeattributes',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/manufacturers',
            'manufacturers',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/orders',
            'orders',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/payments',
            'payments',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/fields',
            'fields',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/fieldvalues',
            'fieldvalues',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productimages',
            'productimages',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productlabels',
            'productlabels',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/products',
            'products',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/reviews',
            'reviews',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/shippings',
            'shippings',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/shippingsprices',
            'shippingsprices',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/units',
            'units',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/usergroups',
            'usergroups',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/users',
            'users',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/vendors',
            'vendors',
            ['component' => 'com_jshopping']
        );
        
        $router->createCRUDRoutes(
            'v1/shop/orderstatus',
            'orderstatus',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/orderitems',
            'orderitems',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/languages',
            'languages',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/addons',
            'addons',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/configs',
            'configs',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/configseos',
            'configseos',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/configstatictexts',
            'configstatictexts',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/importexports',
            'importexports',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/orderhistorys',
            'orderhistorys',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/paymenttrxs',
            'paymenttrxs',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/paymenttrxdatas',
            'paymenttrxdatas',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsattrs',
            'productsattrs',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsattr2s',
            'productsattr2s',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsfiles',
            'productsfiles',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsoptions',
            'productsoptions',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsprices',
            'productsprices',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsrelations',
            'productsrelations',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsvideos',
            'productsvideos',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/shippingmethodpricecountries',
            'shippingmethodpricecountries',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/shippingmethodpriceweights',
            'shippingmethodpriceweights',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productsfreeattrs',
            'productsfreeattrs',
            ['component' => 'com_jshopping']
        );

        $router->createCRUDRoutes(
            'v1/shop/productfields',
            'productfields',
            ['component' => 'com_jshopping']
        );

    }
}
