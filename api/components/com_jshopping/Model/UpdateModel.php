<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Lib\ImageLib;
use stdClass;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UpdateModel extends BaseModel implements ItemModelInterface
{

    public function validateAddData(array $data): void
    {
        if (empty($data['type'])) {
            throw new Save('Missing required field: type', 400);
        }

        $type = $data['type'];

        if ($type === 'file') {
            if (empty($data['filezip'])) {
                throw new Save('Missing required field: filezip', 400);
            }
        } elseif ($type === 'folder') {
            if (empty($data['folder'])) {
                throw new Save('Missing required field: folder', 400);
            }
        } else {
            throw new Save('Invalid type value. Allowed: file, folder', 400);
        }
    }

    public function saveItem(array $data): int
    {
        $installtype = $data['type'];
        if ($installtype == 'file') {
            $install_path = $data['file'];
        } else {
            $install_path = $data['folder'];
        }
        $model = JSFactory::getModel('Update');
        try {
		    $model->install($install_path, $installtype);
        } catch (\Exception $e) {
            throw new Save($e->getMessage());
            Helper::saveToLog("install.log", $e->getMessage());
        }
        return 1;
    }

    public function processBase64filezip(array $data): array
    {
        $fileBytes = base64_decode($data['filezip'], true);
        if ($fileBytes === false) {
            throw new Save('Invalid base64 filezip data', 400);
        }
        $config = Factory::getConfig();
        $tmp_dest = $config->get('tmp_path');
        $pathFull = $tmp_dest."/".uniqid('apiinstall_').'.zip';

        if (file_put_contents($pathFull, $fileBytes) === false) {
            throw new Save('Failed to save file', 500);
        }
        @chmod($pathFull, 0777);
        $data['file'] = $pathFull;
        return $data;
    }

    public function getItem($pk = null)
    {
        $table = new stdClass();
        $table->id = 1;
        $table->result = 'Ok';
        return $table;
    }
}
