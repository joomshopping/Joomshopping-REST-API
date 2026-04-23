<?php
namespace Joomla\Component\Jshopping\Api\Controller;

use Joomla\CMS\Filter\InputFilter;
use Joomla\CMS\MVC\Controller\ApiController;
use Joomla\CMS\MVC\Controller\Exception\ResourceNotFound;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class BaseController extends ApiController
{
    protected $item_model = '';
    protected $pkField = 'id';
    protected $multiLang = 0;
    protected $multiLangFields = ['name', 'alias', 'short_description', 'description'];
    protected $filedsRaw = ['description'];

    protected function getRequestData(): array
    {
        Helper::saveToLog("web_service.log", $this->input->json->getRaw());
        $data      = json_decode($this->input->json->getRaw(), true) ?? [];
        $filter    = InputFilter::getInstance();
        $rawFields = $this->filedsRaw;

        if ($this->multiLang) {
            $lang = JSFactory::getLang();
            foreach ($this->multiLangFields as $field) {
                if (isset($data[$field])) {
                    $data[$lang->get($field)] = $data[$field];
                }
            }
            foreach ($this->filedsRaw as $field) {
                if (\in_array($field, $this->multiLangFields, true)) {
                    $rawFields[] = $lang->get($field);
                }
            }
        }

        foreach ($data as $key => $value) {
            if (is_string($value) && !\in_array($key, $rawFields, true)) {
                $data[$key] = $filter->clean($value, 'string');
            }
        }

        return $data;
    }

    public function add()
    {
        $data  = $this->getRequestData();
        $model = $this->getModel($this->item_model);
        $model->validateAddData($data);
        $id = $model->saveItem($data);
        $this->displayItem($id);
    }

    public function edit()
    {
        $id = $this->input->getInt('id');
        if (!$id) {
            throw new ResourceNotFound('', 404);
        }
        $data                 = $this->getRequestData();
        $data[$this->pkField] = $id;
        $model = $this->getModel($this->item_model);
        $model->validateEditData($data);
        if (!$model->getItem($id)) {
            throw new ResourceNotFound('', 404);
        }
        $model->saveItem($data);
        $this->displayItem($id);
    }

    public function delete($id = null)
    {
        $id = $this->input->getInt('id');
        if (!$id) {
            throw new ResourceNotFound('', 404);
        }
        $model = $this->getModel($this->item_model);
        if (!$model->getItem($id)) {
            throw new ResourceNotFound('', 404);
        }
        $model->deleteItem($id);
        $this->app->setHeader('status', 204);
    }
}
