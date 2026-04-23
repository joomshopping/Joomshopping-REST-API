<?php
namespace Joomla\Component\Jshopping\Api\Controller;
use Joomla\CMS\Filter\InputFilter;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductsController extends BaseController
{
    protected $contentType = 'products';
    protected $default_view = 'products';
    protected $item_model = 'Product';
    protected $pkField = 'product_id';
    protected $filedsRaw = ['images', 'description'];
    protected $multiLang = 1;
    protected $multiLangFields = ['name', 'alias', 'short_description', 'description', 'meta_title', 'meta_description', 'meta_keyword'];

    public function displayList()
    {
        $apiFilterInfo = $this->input->get('filter', [], 'array');
        $apiListInfo = $this->input->get('list', [], 'array');
        $filter        = InputFilter::getInstance();

        if (\array_key_exists('category', $apiFilterInfo)) {
            $this->modelState->set('filter.category', $filter->clean($apiFilterInfo['category'], 'INT'));
        }

        if (\array_key_exists('ordering', $apiListInfo)) {
            $this->modelState->set('list.ordering', $filter->clean($apiListInfo['ordering'], 'STRING'));
        }

        if (\array_key_exists('direction', $apiListInfo)) {
            $this->modelState->set('list.direction', $filter->clean($apiListInfo['direction'], 'STRING'));
        }
        if (\array_key_exists('display', $apiListInfo)) {
            $this->modelState->set('list.display', $filter->clean($apiListInfo['display'], 'STRING'));
        }

        return parent::displayList();
    }

}
