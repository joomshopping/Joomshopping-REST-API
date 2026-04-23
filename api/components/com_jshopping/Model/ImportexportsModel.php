<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ListModel;

\defined('_JEXEC') or die;

class ImportexportsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        return $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_import_export'))
            ->order($db->qn('name') . ' ASC');
    }
}
