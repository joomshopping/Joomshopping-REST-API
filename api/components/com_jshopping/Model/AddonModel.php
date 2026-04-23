<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AddonModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'addon';
    protected $pkField = 'id';

    public function validateAddData(array $data): void
    {
        $required = ['alias', 'name'];
        $missing  = [];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                $missing[] = $field;
            }
        }

        if ($missing) {
            throw new Save('Missing required fields: ' . implode(', ', $missing), 400);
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
