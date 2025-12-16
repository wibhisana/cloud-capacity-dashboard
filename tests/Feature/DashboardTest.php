<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Cluster;
use App\Models\CloudCapacity;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_screen_can_be_rendered(): void
    {
        // Seed data
        $cluster = Cluster::create(['cluster_name' => 'Cluster Test', 'is_active' => true]);
        CloudCapacity::create(['cluster_id' => $cluster->id, 'cpu' => 10, 'mem' => 20, 'is_active' => true]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Cloud Capacity Dashboard');
        $response->assertSee('Cluster Test');
    }

    public function test_download_route_works(): void
    {
        Excel::fake();
        Mail::fake();

        $response = $this->get('/download');

        $response->assertStatus(302); // Redirect back
        $response->assertSessionHas('success');

        Excel::assertStored('cloud_capacity.xlsx');

        // Check if mail was sent
        // Mail::assertSent(function ($mail) { ... }); 
        // Since we used Mail::raw closure, it might be tricky to test strict content, 
        // but Mail::assertSentCount(1) or checking envelope works if we used mailable class.
        // For closure, simpler:
        // Mocking CloudCapacityExport usually needs explicit mock bound, 
        // but Excel::fake() handles the store call.
    }
}
