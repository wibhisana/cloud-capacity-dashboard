<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class SalesOrderHeader extends Model
{
    protected $table = 'saleslt_sales_order_header';
    protected $primaryKey = 'SalesOrderID';
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(SalesOrderDetail::class, 'SalesOrderID');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'CustomerID');
    }

    public function shipAddress()
    {
        return $this->belongsTo(Address::class, 'ShipToAddressID');
    }

    public function billAddress()
    {
        return $this->belongsTo(Address::class, 'BillToAddressID');
    }
}
