<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class SalesOrderDetail extends Model
{
    protected $table = 'saleslt_sales_order_detail';
    protected $primaryKey = 'SalesOrderDetailID';
    protected $guarded = [];

    public function header()
    {
        return $this->belongsTo(SalesOrderHeader::class, 'SalesOrderID');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'ProductID');
    }
}
