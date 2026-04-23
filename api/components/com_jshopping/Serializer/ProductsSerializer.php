<?php
namespace Joomla\Component\Jshopping\Api\Serializer;

use Joomla\CMS\Serializer\JoomlaSerializer;
use Tobscure\JsonApi\Collection;
use Tobscure\JsonApi\Relationship;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class ProductsSerializer extends JoomlaSerializer
{
    public function categories($model)
    {
        if (empty($model->categories)) {
            return null;
        }

        return new Relationship(new Collection($model->categories, new JoomlaSerializer('categories')));
    }

    public function images($model)
    {
        if (empty($model->images)) {
            return null;
        }

        return new Relationship(new Collection($model->images, new JoomlaSerializer('productimages')));
    }

    public function attrs($model)
    {
        if (empty($model->attrs)) {
            return null;
        }

        return new Relationship(new Collection($model->attrs, new JoomlaSerializer('productsattrs')));
    }

    public function attr2s($model)
    {
        if (empty($model->attr2s)) {
            return null;
        }

        return new Relationship(new Collection($model->attr2s, new JoomlaSerializer('productsattr2s')));
    }

    public function files($model)
    {
        if (empty($model->files)) {
            return null;
        }

        return new Relationship(new Collection($model->files, new JoomlaSerializer('productsfiles')));
    }

    public function freeattrs($model)
    {
        if (empty($model->freeattrs)) {
            return null;
        }

        return new Relationship(new Collection($model->freeattrs, new JoomlaSerializer('productsfreeattrs')));
    }

    public function options($model)
    {
        if (empty($model->options)) {
            return null;
        }

        return new Relationship(new Collection($model->options, new JoomlaSerializer('productsoptions')));
    }

    public function prices($model)
    {
        if (empty($model->prices)) {
            return null;
        }

        return new Relationship(new Collection($model->prices, new JoomlaSerializer('productsprices')));
    }

    public function relations($model)
    {
        if (empty($model->relations)) {
            return null;
        }

        return new Relationship(new Collection($model->relations, new JoomlaSerializer('productsrelations')));
    }

    public function videos($model)
    {
        if (empty($model->videos)) {
            return null;
        }

        return new Relationship(new Collection($model->videos, new JoomlaSerializer('productsvideos')));
    }
}
