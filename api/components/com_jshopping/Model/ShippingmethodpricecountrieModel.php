<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ShippingmethodpricecountrieModel extends \Joomla\CMS\MVC\Model\BaseModel implements ItemModelInterface
{
    public function getItem($pk = null)
    {
        $pk = (int) ($pk ?? $this->getState('Shippingmethodpricecountries.id'));
        if (!$pk) {
            return null;
        }
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_shipping_method_price_countries'))
            ->where($db->qn('sh_method_country_id') . ' = ' . $pk);
        $db->setQuery($query);
        return $db->loadObject() ?: null;
    }

    public function saveItem(array $data): int
    {
        $db = Factory::getDbo();

        if (!empty($data['sh_method_country_id'])) {
            $id    = (int) $data['sh_method_country_id'];
            $query = $db->getQuery(true)->update($db->qn('#__jshopping_shipping_method_price_countries'));
            if (isset($data['country_id'])) {
                $query->set($db->qn('country_id') . ' = ' . (int) $data['country_id']);
            }
            if (isset($data['sh_pr_method_id'])) {
                $query->set($db->qn('sh_pr_method_id') . ' = ' . (int) $data['sh_pr_method_id']);
            }
            $query->where($db->qn('sh_method_country_id') . ' = ' . $id);
            $db->setQuery($query);
            $db->execute();
            return $id;
        }

        $query = $db->getQuery(true)
            ->insert($db->qn('#__jshopping_shipping_method_price_countries'))
            ->columns($db->qn(['country_id', 'sh_pr_method_id']))
            ->values(implode(',', [(int) $data['country_id'], (int) $data['sh_pr_method_id']]));
        $db->setQuery($query);
        $db->execute();
        return (int) $db->insertid();
    }

    public function deleteItem(int $pk): void
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->delete($db->qn('#__jshopping_shipping_method_price_countries'))
            ->where($db->qn('sh_method_country_id') . ' = ' . $pk);
        $db->setQuery($query);
        $db->execute();
    }

    public function validateAddData(array $data): void
    {
        foreach (['country_id', 'sh_pr_method_id'] as $field) {
            if (empty($data[$field])) {
                throw new Save('Missing required field: ' . $field, 400);
            }
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['sh_method_country_id']);
        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
