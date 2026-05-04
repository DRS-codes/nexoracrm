<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Deal;

class DealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deals = [
            [
                'lead_id' => 1,
                'owner_id' => 1,
                'stage_id' => 1,
                'title' => 'Deal with Acme Corp',
                'value' => 50000.00,
                'probability' => 70,
                'status' => 'open',
                'expected_close_date' => now()->addDays(30),
            ],
            [
                'lead_id' => 2,
                'owner_id' => 2,
                'stage_id' => 2,
                'title' => 'Deal with Beta Inc',
                'value' => 75000.00,
                'probability' => 50,
                'status' => 'open',
                'expected_close_date' => now()->addDays(45),
            ],
            [
                'lead_id' => 3,
                'owner_id' => 3,
                'stage_id' => 3,
                'title' => 'Deal with Gamma LLC',
                'value' => 100000.00,
                'probability' => 30,
                'status' => 'open',
                'expected_close_date' => now()->addDays(60),
            ],
        ];

        foreach ($deals as $deal) {
            Deal::create($deal);
        }   
    }
}
