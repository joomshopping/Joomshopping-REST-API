<?php
namespace Joomla\Component\Jshopping\Api\Model;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CountriesModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = $db->getQuery(true)
            ->select([
                $db->qn('country_id'),
                $db->qn($lang->get('name'), 'name'),
                $db->qn('country_publish'),
                $db->qn('ordering'),
                $db->qn('country_code'),
                $db->qn('country_code_2'),
            ])
            ->from($db->qn('#__jshopping_countries'))
            ->order($db->qn('ordering') . ' ASC');
        return $query;
    }
}
