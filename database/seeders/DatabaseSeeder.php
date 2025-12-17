<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $clusterA = \App\Models\Cluster::create(['cluster_name' => 'Cluster A', 'is_active' => true]);
        $clusterB = \App\Models\Cluster::create(['cluster_name' => 'Cluster B', 'is_active' => true]);
        $clusterC = \App\Models\Cluster::create(['cluster_name' => 'Cluster C', 'is_active' => true]);

        \App\Models\CloudCapacity::create(['cluster_id' => $clusterA->id, 'cpu' => 100, 'mem' => 256, 'is_active' => true]);
        \App\Models\CloudCapacity::create(['cluster_id' => $clusterA->id, 'cpu' => 50, 'mem' => 128, 'is_active' => true]);

        \App\Models\CloudCapacity::create(['cluster_id' => $clusterB->id, 'cpu' => 200, 'mem' => 512, 'is_active' => true]);

        \App\Models\CloudCapacity::create(['cluster_id' => $clusterC->id, 'cpu' => 80, 'mem' => 64, 'is_active' => true]);

        $this->call(SalesLTSeeder::class);
    }
}
