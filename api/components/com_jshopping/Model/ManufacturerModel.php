<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\Ie\Image;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ManufacturerModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'manufacturer';
    protected $pkField = 'manufacturer_id';
    protected $orderingField = 'ordering';

    public function validateAddData(array $data): void
    {
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        if (empty($data[$nameField])) {
            throw new Save('Missing required field: ' . $nameField, 400);
        }
    }

    public function validateEditData(array $data): void
    {
        unset($data['manufacturer_id']);

        if (empty($data)) {
            throw new Save('No valid fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $path = JSFactory::getConfig()->image_manufs_path;
        if (!empty($data['image.base64'])) {
            $data['manufacturer_logo'] = $this->saveFileByBase64($data['image.base64'], $path, $data['manufacturer_logo'] ?? null, 'jpg');
            unset($data['image.base64']);
        }
        if (!empty($data['image.url'])) {
            $data['manufacturer_logo'] = $this->saveFileByUrl($data['image.url'], $path, $data['manufacturer_logo'] ?? null, 'jpg');
            unset($data['image.url']);
        }
        return parent::saveItem($data);
    }
}
