<?php
namespace Joomla\Component\Jshopping\Api\Controller;
use Joomla\CMS\Filter\InputFilter;

\defined('_JEXEC') or die;

class ProductsattrsController extends BaseController
{
    protected $contentType = 'productsattrs';
    protected $default_view = 'productsattrs';
    protected $item_model = 'Productsattr';
    protected $pkField = 'product_attr_id';

    public function displayList()
    {
        $apiFilterInfo = $this->input->get('filter', [], 'array');
        $filter        = InputFilter::getInstance();

        if (\array_key_exists('product_id', $apiFilterInfo)) {
            $this->modelState->set('filter.product_id', $filter->clean($apiFilterInfo['product_id'], 'INT'));
        }

        return parent::displayList();
    }
}
