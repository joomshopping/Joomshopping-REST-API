<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ConfigModel extends \Joomla\CMS\MVC\Model\BaseModel implements ItemModelInterface
{
    public function getItem($pk = null)
    {
        $pk = (int) ($pk ?? $this->getState('Config.id'));
        if (!$pk) {
            return null;
        }

        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->qn('#__jshopping_configs'))
            ->where($db->qn('id') . ' = ' . $pk);
        $db->setQuery($query);

        return $db->loadObject() ?: null;
    }

    public function saveItem(array $data): int
    {
        $db = Factory::getDbo();

        if (!empty($data['id'])) {
            // Update existing row
            $id    = (int) $data['id'];
            $query = $db->getQuery(true)->update($db->qn('#__jshopping_configs'));

            if (isset($data['key'])) {
                $query->set($db->qn('key') . ' = ' . $db->q($data['key']));
            }
            if (isset($data['value'])) {
                $query->set($db->qn('value') . ' = ' . $db->q($data['value']));
            }
            if (isset($data['config_id'])) {
                $query->set($db->qn('config_id') . ' = ' . (int) $data['config_id']);
            }

            $query->where($db->qn('id') . ' = ' . $id);
            $db->setQuery($query);
            $db->execute();

            return $id;
        }

        // Insert new row
        $query = $db->getQuery(true)
            ->insert($db->qn('#__jshopping_configs'))
            ->columns($db->qn(['config_id', 'key', 'value']))
            ->values(implode(',', [
                (int) ($data['config_id'] ?? 1),
                $db->q($data['key']),
                $db->q($data['value'] ?? ''),
            ]));
        $db->setQuery($query);
        $db->execute();

        return (int) $db->insertid();
    }

    public function deleteItem(int $pk): void
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->delete($db->qn('#__jshopping_configs'))
            ->where($db->qn('id') . ' = ' . $pk);
        $db->setQuery($query);
        $db->execute();
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['key'])) {
            throw new Save('Missing required field: key', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['id']);

        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
