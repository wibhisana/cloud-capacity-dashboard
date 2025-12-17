<?php

namespace App\Models\SalesLT;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'saleslt_address';
    protected $primaryKey = 'AddressID';
    protected $guarded = [];
}
