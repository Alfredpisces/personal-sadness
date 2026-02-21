<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Manager Account
        User::create([
            'name' => 'John Manager',
            'email' => 'manager@cafease.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

        // Create Barista Account
        User::create([
            'name' => 'Jane Barista',
            'email' => 'barista@cafease.com',
            'password' => Hash::make('password123'),
            'role' => 'barista',
        ]);

        // Create Cashier Account
        User::create([
            'name' => 'Bob Cashier',
            'email' => 'cashier@cafease.com',
            'password' => Hash::make('password123'),
            'role' => 'cashier',
        ]);
    }
}