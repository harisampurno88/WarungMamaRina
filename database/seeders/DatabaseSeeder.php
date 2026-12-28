<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@dapurmamarina.com'],
            [
                'name' => 'Admin Dapur Mama Rina',
                'password' => Hash::make('dapurmamarina123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
