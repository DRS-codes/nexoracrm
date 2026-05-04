<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PipelineStageSeeder::class,
            LeadSourceSeeder::class,
            UserSeeder::class,
            LeadSeeder::class,
            DealSeeder::class,
            ActivitySeeder::class,

        ]);
    }
}
