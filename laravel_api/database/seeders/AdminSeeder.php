<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@applynow.com'],
            [
                'password' => Hash::make('password123'),
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'owner',
                'is_active' => true,
            ]
        );
    }
}
