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
        User::create([
            'name' => 'Admin',
            'email' => 'admin@parkir.com',
            'password' => bcrypt('admin123'),
            'peran' => 'admin',
        ]);
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@parkir.com',
            'password' => bcrypt('petugas123'),
            'peran' => 'petugas',
        ]);
        User::create([
            'name' => 'Owner',
            'email' => 'owner@parkir.com',
            'password' => bcrypt('owner123'),
            'peran' => 'owner',
        ]);
    }
}
