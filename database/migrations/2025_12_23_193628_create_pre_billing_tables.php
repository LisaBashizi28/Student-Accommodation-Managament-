<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add pre-billing columns to tenants table
        Schema::table('tenants', function (Blueprint $table) {
            // Check if columns already exist before adding
            if (!Schema::hasColumn('tenants', 'is_pre_billed')) {
                $table->boolean('is_pre_billed')->default(false);
            }
            
            if (!Schema::hasColumn('tenants', 'pre_billed_at')) {
                $table->timestamp('pre_billed_at')->nullable();
            }
            
            if (!Schema::hasColumn('tenants', 'pre_billed_by')) {
                $table->unsignedBigInteger('pre_billed_by')->nullable();
                
                // Add foreign key constraint
                $table->foreign('pre_billed_by')
                      ->references('id')
                      ->on('users')
                      ->nullOnDelete();
            }
            
            if (!Schema::hasColumn('tenants', 'pre_billing_notes')) {
                $table->text('pre_billing_notes')->nullable();
            }
            
            // Add invoice-related columns if they don't exist
            if (!Schema::hasColumn('tenants', 'has_invoice')) {
                $table->boolean('has_invoice')->default(false);
            }
            
            if (!Schema::hasColumn('tenants', 'invoiced_at')) {
                $table->timestamp('invoiced_at')->nullable();
            }
            
            if (!Schema::hasColumn('tenants', 'invoiced_by')) {
                $table->unsignedBigInteger('invoiced_by')->nullable();
                
                // Add foreign key constraint
                $table->foreign('invoiced_by')
                      ->references('id')
                      ->on('users')
                      ->nullOnDelete();
            }
            
            // Add index for quick filtering if it doesn't exist
            if (!Schema::hasIndex('tenants', ['is_pre_billed', 'status'])) {
                $table->index(['is_pre_billed', 'status']);
            }
        });
        
        // Create pre-billing history/audit table if it doesn't exist
        if (!Schema::hasTable('pre_billing_history')) {
            Schema::create('pre_billing_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->enum('action', ['pre_billed', 'pre-billing_removed', 'invoice_generated']);
                $table->unsignedBigInteger('performed_by');
                $table->decimal('amount', 10, 2)->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->foreign('tenant_id')
                      ->references('id')
                      ->on('tenants')
                      ->cascadeOnDelete();
                      
                $table->foreign('performed_by')
                      ->references('id')
                      ->on('users')
                      ->cascadeOnDelete();
                      
                $table->index(['tenant_id', 'action', 'created_at']);
            });
        }
    }

    public function down()
    {
        // Drop the pre_billing_history table if it exists
        Schema::dropIfExists('pre_billing_history');
        
        // Remove columns from tenants table
        Schema::table('tenants', function (Blueprint $table) {
            // Drop foreign keys if they exist
            if (Schema::hasColumn('tenants', 'pre_billed_by')) {
                $table->dropForeign(['pre_billed_by']);
            }
            
            if (Schema::hasColumn('tenants', 'invoiced_by')) {
                $table->dropForeign(['invoiced_by']);
            }
            
            // Drop index if it exists
            if (Schema::hasIndex('tenants', ['is_pre_billed', 'status'])) {
                $table->dropIndex(['is_pre_billed', 'status']);
            }
            
            // Drop columns
            $columnsToDrop = [];
            $columns = [
                'is_pre_billed',
                'pre_billed_at',
                'pre_billed_by',
                'pre_billing_notes',
                'has_invoice',
                'invoiced_at',
                'invoiced_by'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('tenants', $column)) {
                    $columnsToDrop[] = $column;
                }
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};