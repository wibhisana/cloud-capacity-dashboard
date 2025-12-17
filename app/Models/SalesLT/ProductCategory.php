<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $table = 'saleslt_product_category';
    protected $primaryKey = 'ProductCategoryID';
    protected $guarded = [];

    public function products()
    {
        return $this->hasMany(Product::class, 'ProductCategoryID');
    }

    public function parent()
    {
        return $this->belongsTo(ProductCategory::class, 'ParentProductCategoryID');
    }
}
