<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'saleslt_product_model';
    protected $primaryKey = 'ProductModelID';
    protected $guarded = [];

    public function descriptions()
    {
        return $this->belongsToMany(ProductDescription::class, 'saleslt_product_model_product_description', 'ProductModelID', 'ProductDescriptionID')
            ->withPivot('Culture');
    }
}
