<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\Ie\Image;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductlabelModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'productlabel';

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
        $lang      = JSFactory::getLang();
        $nameField = $lang->get('name');

        $valid = !empty($data[$nameField]) || isset($data['image']) || !empty($data['image.base64']) || !empty($data['image.url']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $path = JSFactory::getConfig()->image_labels_path;
        if (!empty($data['image.base64'])) {
            $data['image'] = $this->saveFileByBase64($data['image.base64'], $path, $data['image'] ?? null, 'jpg');
            unset($data['image.base64']);
        }
        if (!empty($data['image.url'])) {
            $data['image'] = $this->saveFileByUrl($data['image.url'], $path, $data['image'] ?? null, 'jpg');
            unset($data['image.url']);
        }
        return parent::saveItem($data);
    }
}
