<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'Cashier',
            'slug' => 'cashier',
            'description' => 'Handles cash and payment transactions',
        ]);

        Role::create([
            'name' => 'Barista',
            'slug' => 'barista',
            'description' => 'Prepares beverages and food items',
        ]);

        Role::create([
            'name' => 'Manager',
            'slug' => 'manager',
            'description' => 'Manages staff and operations',
        ]);
    }
}