<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateTestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create Manager user
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@cafeease.com',
            'password' => Hash::make('password123'),
        ]);
        $manager->roles()->attach(Role::where('slug', 'manager')->first());

        // Create Cashier user
        $cashier = User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@cafeease.com',
            'password' => Hash::make('password123'),
        ]);
        $cashier->roles()->attach(Role::where('slug', 'cashier')->first());

        // Create Barista user
        $barista = User::create([
            'name' => 'Barista User',
            'email' => 'barista@cafeease.com',
            'password' => Hash::make('password123'),
        ]);
        $barista->roles()->attach(Role::where('slug', 'barista')->first());

        $this->command->info('Test users created successfully!');
    }
}