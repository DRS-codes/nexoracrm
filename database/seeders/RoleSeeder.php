<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Roles;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Roles::insert([
            ['name' => 'Admin', 'description' => 'Full access', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sales', 'description' => 'Handles leads and deals', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
