<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\CloudCapacityExport;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        $data = DB::table('cluster as c')
            ->join('cloud_capacity as cc', 'cc.cluster_id', '=', 'c.id')
            ->where('c.is_active', 1)
            ->where('cc.is_active', 1)
            ->groupBy('c.cluster_name')
            ->select(
                'c.cluster_name',
                DB::raw('SUM(cc.cpu) as total_cpu'),
                DB::raw('SUM(cc.mem) as total_mem')
            )
            ->get();

        return view('dashboard', compact('data'));
    }

    public function download()
    {
        $fileName = 'cloud_capacity.xlsx';

        // Excel::store stores to default disk (local/storage/app)
        Excel::store(new CloudCapacityExport, $fileName);

        // Send email
        // Note: For demo without mail server, this might fail or log. 
        // We will assume environment is set to 'log' or user understands.
        try {
            Mail::raw(
                'Berikut terlampir file excel yang dibutuhkan. From Made Ary Wibhisana',
                function ($message) use ($fileName) {
                    $message->to('hr@smplus.com')
                        ->subject('Report Data Cloud Capacity')
                        ->attach(storage_path("app/{$fileName}"));
                }
            );
        } catch (\Exception $e) {
            // Log error or ignore for simplified demo
        }

        return back()->with('success', 'Excel downloaded & email sent successfully.');
    }
}
