<?php
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

defined('_JEXEC') or die();
$db = Factory::getDbo();

$addon = JSFactory::getTable('addon');

$addon->unInstallJoomlaExtension('plugin', 'jshopping', 'webservices');

$addon->deleteFolders([
    'components/com_jshopping/addons/web_services/',
    'plugins/webservices/jshopping/',
]);
