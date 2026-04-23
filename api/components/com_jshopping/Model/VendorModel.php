<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class VendorModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'vendor';

    public function validateAddData(array $data): void
    {
        if (empty($data['shop_name'])) {
            throw new Save('Missing required field: shop_name', 400);
        }
        if (empty($data['f_name'])) {
            throw new Save('Missing required field: f_name', 400);
        }
        if (empty($data['l_name'])) {
            throw new Save('Missing required field: l_name', 400);
        }
        if (empty($data['email'])) {
            throw new Save('Missing required field: email', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $path = JSFactory::getConfig()->image_vendors_path;
        if (!empty($data['logo.base64'])) {
            $data['logo'] = $this->saveFileByBase64($data['logo.base64'], $path, $data['logo'] ?? null, 'jpg');
            unset($data['logo.base64']);
        }
        if (!empty($data['logo.url'])) {
            $data['logo'] = $this->saveFileByUrl($data['logo.url'], $path, $data['logo'] ?? null, 'jpg');
            unset($data['logo.url']);
        }
        return parent::saveItem($data);
    }
}
