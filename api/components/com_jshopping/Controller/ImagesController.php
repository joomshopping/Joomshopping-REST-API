<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ImagesController extends BaseController
{
    protected $contentType = 'images';
    protected $default_view = 'images';
    
    public function displayList()
    {
        $apiListInfo = $this->input->get('list', [], 'array');        
        if (\array_key_exists('display', $apiListInfo)) {
            $this->modelState->set('list.display', $apiListInfo['display']);
        }
        return parent::displayList();
    }
}
