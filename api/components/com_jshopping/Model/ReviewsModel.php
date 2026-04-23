<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ReviewsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('review_id'),
                $db->qn('product_id'),
                $db->qn('user_id'),
                $db->qn('user_name'),
                $db->qn('user_email'),
                $db->qn('mark'),
                $db->qn('review'),
                $db->qn('time'),
                $db->qn('publish'),
                $db->qn('ip'),
            ])
            ->from($db->qn('#__jshopping_products_reviews'))
            ->order($db->qn('review_id') . ' DESC');

        return $query;
    }
}
