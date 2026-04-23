<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class UpdateController extends BaseController
{
    protected $contentType = 'update';
    protected $default_view = 'update';
    protected $item_model = 'Update';
    protected $pkField = 'id';

    public function add()
    {
        $data  = $this->getRequestData();
        $model = $this->getModel($this->item_model);
        if (!empty($data['filezip'])) {
            $data = $model->processBase64filezip($data);
        }
        $model->validateAddData($data);
        $id = $model->saveItem($data);
        $this->displayItem($id);
    }
}
