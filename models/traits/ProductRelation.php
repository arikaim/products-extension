<?php
/**
 * Arikaim
 *
 * @link        http://www.arikaim.com
 * @copyright   Copyright (c)  Intersoft Ltd <info@arikaim.com>
 * @license     http://www.arikaim.com/license
 * 
*/
namespace Arikaim\Extensions\Products\Models\Traits;

use Arikaim\Extensions\Products\Models\Products;

/**
 * Product relation trait
 */
trait ProductRelation
{
    /**
     *  Init trait
     */
    protected function initializeProductRelation()
    {
        $this->fillable[] = 'product_id';
    }

    /**
     * Product relation
     *
     * @return object|null
     */
    public function product()
    {
        return $this->belongsTo(Products::class,'product_id');
    }
}
