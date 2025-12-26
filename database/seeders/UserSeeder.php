<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Site;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //  User::truncate();
        $site = Site::first();

        // Admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Building Manager
        $manager = User::create([
            'name' => 'Building Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'site_id' => $site?->id,
            'phone' => '+27123456789',
            'is_active' => true,
        ]);
        $manager->assignRole('building_manager');

        // Finance Officer
        $finance = User::create([
            'name' => 'Finance Officer',
            'email' => 'finance@example.com',
            'password' => Hash::make('password'),
            'site_id' => $site?->id,
            'is_active' => true,
        ]);
        $finance->assignRole('finance_officer');
    }
}
