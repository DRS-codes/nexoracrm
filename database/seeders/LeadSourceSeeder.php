<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeadSource;

class LeadSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $now = now();
        LeadSource::insert([
            ['name' => 'Website', 'type' => 'organic', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Google Ads', 'type' => 'paid', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Facebook Ads', 'type' => 'paid', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Referral', 'type' => 'referral', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manual Entry', 'type' => 'manual', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'API', 'type' => 'api', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
