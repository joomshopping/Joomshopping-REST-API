<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

$name = 'Web Services JoomShopping';
$type = 'plugin';
$alias = 'web_services';
$version = '1.0.12';

$addon = JSFactory::getTable('addon');
$addon->loadAlias($alias);
$addon->set('name', $name);
$addon->set('version', $version);
$addon->set('uninstall', '/components/com_jshopping/addons/'.$alias.'/uninstall.php');
$addon->_publish = 1;

$addon->_dependencies = [
    [
        'alias' => 'lib_ie',
        'name' => 'Lib Ie',
        'version' => '1.0.2'
    ]    
];

$addon->store();


$data = array(
	'name' => $name,
	'type' => $type,
	'element' => 'jshopping',
	'folder' => 'webservices',
	'client_id' => '0',
	'enabled' => '1',
	'access' => '1',
	'protected' => '0',
);
$addon->installJoomlaExtension($data);
