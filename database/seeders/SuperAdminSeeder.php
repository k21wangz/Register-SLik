<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if superadmin exists
        $superAdmin = User::where('email', 'superadmin@reegister.id')->first();

        if (!$superAdmin) {
            User::create([
                'name' => 'Super Administrator',
                'email' => 'superadmin@reegister.id',
                'password' => Hash::make('password'), // Default password
                'branch_code' => 'KP',
                'role' => 'Super Admin',
            ]);
            $this->command->info('Super Admin created: superadmin@reegister.id / password');
        } else {
             $superAdmin->update(['role' => 'Super Admin']);
             $this->command->info('Existing user updated to Super Admin.');
        }
    }
}
