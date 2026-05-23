<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@perpus.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Petugas
        User::firstOrCreate(
            ['email' => 'petugas@perpus.com'],
            [
                'name'     => 'Petugas',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
            ]
        );

        // User biasa
        User::firstOrCreate(
            ['email' => 'user@perpus.com'],
            [
                'name'     => 'User',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );

        $this->call(BookSeeder::class);
    }
}
