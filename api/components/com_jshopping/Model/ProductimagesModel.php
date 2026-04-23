<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductimagesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('image_id'),
                $db->qn('product_id'),
                $db->qn('image_name'),
                $db->qn('name'),
                $db->qn('title'),
                $db->qn('ordering'),
                $db->qn('attrs'),
            ])
            ->from($db->qn('#__jshopping_products_images'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
