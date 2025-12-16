<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class CloudCapacityExport implements FromCollection
{
    public function collection()
    {
        return DB::table('cloud_capacity')->get();
    }
}
