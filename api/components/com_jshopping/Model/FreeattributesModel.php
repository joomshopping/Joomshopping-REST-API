<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class FreeattributesModel extends ListModel
{
    protected function getListQuery()
    {
        $db   = $this->getDatabase();
        $lang = JSFactory::getLang();

        $query = $db->getQuery(true)
            ->select([
                $db->qn('id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('ordering'),
                $db->qn('required'),
                $db->qn('type'),
                $db->qn('publish'),
            ])
            ->from($db->qn('#__jshopping_free_attr'))
            ->order($db->qn('ordering') . ' ASC');

        return $query;
    }
}
