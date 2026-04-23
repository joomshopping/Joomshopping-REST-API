<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ListModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class LanguagesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_languages'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
