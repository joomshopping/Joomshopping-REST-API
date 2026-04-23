<?php
namespace Joomla\Component\Jshopping\Api\Controller;
use Joomla\CMS\Filter\InputFilter;

\defined('_JEXEC') or die;

class Productsattr2sController extends BaseController
{
    protected $contentType = 'productsattr2s';
    protected $default_view = 'productsattr2s';
    protected $item_model = 'Productsattr2';
    protected $pkField = 'id';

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
