<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class CategoryModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'category';
    protected $pkField = 'category_id';
    protected $orderingField = 'ordering';

    public function saveItem(array $data): int
    {
        if (!empty($data['image.base64'])) {
            $image_name = $this->saveFileByBase64($data['image.base64'], JSFactory::getConfig()->image_category_path, $data['category_image'] ?? null, 'jpg');
            $data['category_image'] = $image_name;
            unset($data['image.base64']);            
        }
        if (!empty($data['image.url'])) {
            $image_name = $this->saveFileByUrl($data['image.url'], JSFactory::getConfig()->image_category_path, $data['category_image'] ?? null, 'jpg');
            $data['category_image'] = $image_name;
            unset($data['image.url']);
        }
        return parent::saveItem($data);
    }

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

        $valid = !empty($data[$nameField])
            || isset($data['category_publish'])
            || isset($data['category_parent_id'])
            || isset($data['ordering']);

        if (!$valid) {
            throw new Save('No valid fields to update', 400);
        }
    }
}
