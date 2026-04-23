<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class AddonsController extends BaseController
{
    protected $contentType = 'addons';
    protected $default_view = 'addons';
    protected $item_model = 'Addon';
    protected $pkField = 'id';

    protected function getRequestData(): array
    {
        $data = parent::getRequestData();

        // Serialize params/config if passed as arrays from JSON
        foreach (['params', 'config'] as $field) {
            if (isset($data[$field]) && \is_array($data[$field])) {
                $data[$field] = serialize($data[$field]);
            }
        }

        return $data;
    }
}
