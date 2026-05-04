<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PipelineStage;

class PipelineStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PipelineStage::create([
            'name' => 'New', 'slug' => 'new', 'sort_order' => 1, 'is_won' => false, 'is_lost' => false
        ]);
        PipelineStage::create([
            'name' => 'Contacted', 'slug' => 'contacted', 'sort_order' => 2, 'is_won' => false, 'is_lost' => false
        ]);
        PipelineStage::create([
            'name' => 'Qualified', 'slug' => 'qualified', 'sort_order' => 3, 'is_won' => true, 'is_lost' => false
        ]);
        PipelineStage::create([
            'name' => 'Disqualified', 'slug' => 'disqualified', 'sort_order' => 4, 'is_won' => false, 'is_lost' => true
        ]);
        // PipelineStage::create([
        //     'name' => 'Converted', 'slug' => 'converted', 'sort_order' => 5, 'is_won' => false, 'is_lost' => false
        // ]);
    }
}
