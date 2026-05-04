<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Dhanashree', 'email' => 'dhanashree@example.com', 'password' => bcrypt('password'), 'phone' => '1234567890', 'avatar' => null, 'status' => 'active', 'last_login_at' => now()],
            ['name' => 'Dhanashree1', 'email' => 'dhanashree1@example.com', 'password' => bcrypt('password1'), 'phone' => '1234567890', 'avatar' => null, 'status' => 'active', 'last_login_at' => now()],
            ['name' => 'Dhanashree2', 'email' => 'dhanashree2@example.com', 'password' => bcrypt('password2'), 'phone' => '1234567890', 'avatar' => null, 'status' => 'active', 'last_login_at' => now()],
            ['name' => 'Dhanashree3', 'email' => 'dhanashree3@example.com', 'password' => bcrypt('password3'), 'phone' => '1234567890', 'avatar' => null, 'status' => 'active', 'last_login_at' => now()],
            
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
