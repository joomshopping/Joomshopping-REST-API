<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ImportexportModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'importexport';
    protected $pkField = 'id';

    public function validateAddData(array $data): void
    {
        foreach (['name', 'alias'] as $field) {
            if (empty($data[$field])) {
                throw new Save('Missing required field: ' . $field, 400);
            }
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
