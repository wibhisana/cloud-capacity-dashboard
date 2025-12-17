<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $table = 'saleslt_customer_address';
    public $incrementing = false;
    protected $guarded = [];
}
