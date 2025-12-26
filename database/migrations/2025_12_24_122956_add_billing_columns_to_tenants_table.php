<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('tenants', 'is_pre_billed')) {
                $table->boolean('is_pre_billed')->default(false);
            }
            
            if (!Schema::hasColumn('tenants', 'has_invoice')) {
                $table->boolean('has_invoice')->default(false);
            }
            
            if (!Schema::hasColumn('tenants', 'monthly_rent')) {
                $table->decimal('monthly_rent', 10, 2)->nullable();
            }
        });
        
        // Create pre_billing_history table
        if (!Schema::hasTable('pre_billing_history')) {
            Schema::create('pre_billing_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
                $table->foreignId('performed_by')->constrained('users');
                $table->string('action'); // 'pre-billed', 'invoice_generated'
                $table->decimal('amount', 10, 2);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('pre_billing_history');
        
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['is_pre_billed', 'has_invoice', 'monthly_rent']);
        });
    }
};