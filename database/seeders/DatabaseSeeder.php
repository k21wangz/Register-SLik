<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'CS KP',
            'email' => 'cs@kp.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KP',
            'role' => 'CS',
        ]);

        User::create([
            'name' => 'IT KP',
            'email' => 'it@kp.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KP',
            'role' => 'IT',
        ]);

        User::create([
            'name' => 'Admin KP',
            'email' => 'admin@kp.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KP',
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'Admin KCC',
            'email' => 'admin@kcc.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KCC',
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'CS KCC',
            'email' => 'cs@kcc.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KCC',
            'role' => 'CS',
        ]);

        User::create([
            'name' => 'AO KCC',
            'email' => 'ao@kcc.com',
            'password' => Hash::make('password'),
            'branch_code' => 'KCC',
            'role' => 'AO',
        ]);

    }
}
