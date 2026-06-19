<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@miniseo.local',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Scorer',
            'email' => 'scorer@miniseo.local',
            'password' => 'password',
            'role' => 'scorer',
        ]);

        User::create([
            'name' => 'Viewer',
            'email' => 'viewer@miniseo.local',
            'password' => 'password',
            'role' => 'viewer',
        ]);
    }
}
