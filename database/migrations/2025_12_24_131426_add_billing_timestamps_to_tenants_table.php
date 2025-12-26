<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('tenants', 'pre_billed_at')) {
                $table->timestamp('pre_billed_at')->nullable();
            }

            if (!Schema::hasColumn('tenants', 'pre_billed_by')) {
                $table->foreignId('pre_billed_by')->nullable()->constrained('users');
            }

            if (!Schema::hasColumn('tenants', 'invoiced_at')) {
                $table->timestamp('invoiced_at')->nullable();
            }

            if (!Schema::hasColumn('tenants', 'invoiced_by')) {
                $table->foreignId('invoiced_by')->nullable()->constrained('users');
            }

            if (!Schema::hasColumn('tenants', 'pre_billing_notes')) {
                $table->text('pre_billing_notes')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'pre_billed_at',
                'pre_billed_by',
                'invoiced_at',
                'invoiced_by',
                'pre_billing_notes',
            ]);
        });
    }
};
