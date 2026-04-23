<?php
namespace Joomla\Component\Jshopping\Api\View\Vendors;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderItem = [
        'id', 'shop_name', 'company_name', 'url', 'logo', 'adress', 'city', 'zip', 'state', 'country',
        'f_name', 'l_name', 'middlename', 'phone', 'fax', 'email',
        'benef_bank_info', 'benef_bic', 'benef_conto', 'benef_payee', 'benef_iban',
        'benef_bic_bic', 'benef_swift', 'interm_name', 'interm_swift',
        'identification_number', 'tax_number', 'additional_information',
        'user_id', 'main', 'publish',
    ];

    protected $fieldsToRenderList = [
        'id', 'shop_name', 'company_name', 'url', 'logo', 'adress', 'city', 'zip', 'state', 'country',
        'f_name', 'l_name', 'middlename', 'phone', 'fax', 'email',
        'benef_bank_info', 'benef_bic', 'benef_conto', 'benef_payee', 'benef_iban',
        'benef_bic_bic', 'benef_swift', 'interm_name', 'interm_swift',
        'identification_number', 'tax_number', 'additional_information',
        'user_id', 'main', 'publish',
    ];

    protected function prepareItem($item)
    {
        if (!isset($item)) return $item;
        return $item;
    }
}
