<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

\defined('_JEXEC') or die;

class ConfigseoModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'seo';
    protected $pkField = 'id';
    protected $orderingField = 'ordering';

    public function validateAddData(array $data): void
    {
        if (empty($data['alias'])) {
            throw new Save('Missing required field: alias', 400);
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
