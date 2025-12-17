<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'saleslt_product';
    protected $primaryKey = 'ProductID';
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'ProductCategoryID');
    }

    public function model()
    {
        return $this->belongsTo(ProductModel::class, 'ProductModelID');
    }
}
