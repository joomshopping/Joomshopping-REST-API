<?php
namespace Joomla\Component\Jshopping\Api\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ReviewsController extends BaseController
{
    protected $contentType = 'reviews';
    protected $default_view = 'reviews';
    protected $item_model = 'Review';
    protected $pkField = 'review_id';
}
