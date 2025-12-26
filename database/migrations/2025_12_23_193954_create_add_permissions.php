<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    public function up(): void
    {
        // Create new permissions
        $permissions = [
            // Pricing permissions
            'manage pricing',
            'view pricing',
            
            // Pre-billing permissions
            'create pre-billing',
            'review pre-billing',
            'confirm pre-billing',
            'push to billing',
            
            // Financial permissions
            'adjust balances',
            'approve financial changes',
            
            // Payment reminders
            'send payment reminders',
            
            // Apartment management
            'manage apartments',
            'view apartments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Update roles
        $financeRole = Role::firstOrCreate(['name' => 'finance_officer']);
        $financeRole->syncPermissions([
            'manage pricing',
            'view pricing',
            'review pre-billing',
            'confirm pre-billing',
            'push to billing',
            'adjust balances',
            'approve financial changes',
            'send payment reminders',
        ]);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'create pre-billing',
            'send payment reminders',
            'manage apartments',
            'view apartments',
        ]);
    }

    public function down(): void
    {
        // Remove permissions
    }
};