<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'saleslt_customer';
    protected $primaryKey = 'CustomerID';
    protected $guarded = [];

    public function addresses()
    {
        return $this->belongsToMany(Address::class, 'saleslt_customer_address', 'CustomerID', 'AddressID')
            ->withPivot('AddressType', 'rowguid', 'ModifiedDate');
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrderHeader::class, 'CustomerID');
    }
}
