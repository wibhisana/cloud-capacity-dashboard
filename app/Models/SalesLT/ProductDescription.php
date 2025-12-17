<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class ProductDescription extends Model
{
    protected $table = 'saleslt_product_description';
    protected $primaryKey = 'ProductDescriptionID';
    protected $guarded = [];
}
