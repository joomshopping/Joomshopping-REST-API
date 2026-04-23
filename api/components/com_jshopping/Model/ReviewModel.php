<?php
namespace Joomla\Component\Jshopping\Api\Model;

use Joomla\CMS\MVC\Model\ItemModelInterface;
use Joomla\CMS\MVC\Controller\Exception\Save;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ReviewModel extends BaseModel implements ItemModelInterface
{
    protected $table = 'review';
    protected $pkField = 'review_id';

    protected function findExistingId(array $data): ?int
    {
        if (empty($data['product_id']) || empty($data['user_email'])) return null;
        return $this->findByKeys('#__jshopping_products_reviews', 'review_id',
            ['product_id' => $data['product_id'], 'user_email' => $data['user_email']]);
    }

    public function validateAddData(array $data): void
    {
        if (empty($data['product_id'])) {
            throw new Save('Missing required field: product_id', 400);
        }
        if (empty($data['review'])) {
            throw new Save('Missing required field: review', 400);
        }
        if (!isset($data['mark']) || $data['mark'] === '') {
            throw new Save('Missing required field: mark', 400);
        }
    }

    public function validateEditData(array $data): void
    {
        $check = $data;
        unset($check['review_id']);
        if (empty($check)) {
            throw new Save('No fields to update', 400);
        }
    }

    protected function getNewItemsDafaultFieldDatas($data){
        return ['time' => date('Y-m-d H:i:s')];
    }
}
