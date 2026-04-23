<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductlabelsModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('image'),
            ])
            ->from($db->qn('#__jshopping_product_labels'))
            ->order($db->qn('id') . ' ASC');

        return $query;
    }
}
