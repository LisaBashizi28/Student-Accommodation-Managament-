<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            // Existing permissions
            'manage pricing',
            'view pricing',
            'create pre-billing',
            'review pre-billing',
            'confirm pre-billing',
            'push to billing',
            'adjust balances',
            'approve financial changes',
            'send payment reminders',
            'manage apartments',
            'view apartments',
            
            // New billing permissions
            'pre-bill tenants',      // Admin/Residence Manager can mark tenants for billing
            'generate invoices',     // Finance can generate invoices
            'view billing history',  // Both can view history
            
            // Existing permissions from your routes
            'view rooms',
            'manage tenants',
            'view tenants',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign to roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        // $admin->givePermissionTo([
        //     'create pre-billing',
        //     'send payment reminders',
        //     'manage apartments',
        //     'view apartments',
        //     'pre-bill tenants',
        //     'view billing history',
        //     'manage tenants',
        //     'view tenants',
        //     'view rooms',
        // ]);
        $admin->givePermissionTo(Permission::all());

        $finance = Role::firstOrCreate(['name' => 'finance_officer']);
        $finance->givePermissionTo([
            'manage pricing',
            'view pricing',
            'review pre-billing',
            'confirm pre-billing',
            'push to billing',
            'adjust balances',
            'approve financial changes',
            'generate invoices',
            'view billing history',
        ]);

        // Add residence manager role if needed
        $residenceManager = Role::firstOrCreate(['name' => 'residence_manager']);
        $residenceManager->givePermissionTo([
            'pre-bill tenants',
            'view billing history',
            'view apartments',
            'view tenants',
        ]);
    }
}