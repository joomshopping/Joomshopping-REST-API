<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CategoriesModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();        

        $query = $db->getQuery(true)
            ->select([
                $db->qn('category_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn($lang->get('alias'), 'alias'),
                $db->qn($lang->get('short_description'), 'short_description'),
                $db->qn($lang->get('description'), 'description'),
                $db->qn($lang->get('meta_title'), 'meta_title'),
                $db->qn($lang->get('meta_description'), 'meta_description'),
                $db->qn($lang->get('meta_keyword'), 'meta_keyword'),
                $db->qn('category_parent_id'),
                $db->qn('category_publish'),
                $db->qn('ordering'),
                $db->qn('category_image'),
                $db->qn('access'),
                $db->qn('category_add_date'),
                $db->qn('category_template'),
                $db->qn('products_page'),
                $db->qn('products_row'),
                $db->qn('product_sorting'),
                $db->qn('product_sorting_direction'),
                $db->qn('img_alt'),
                $db->qn('img_title'),
            ])
            ->from($db->qn('#__jshopping_categories'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
