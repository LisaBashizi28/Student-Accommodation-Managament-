<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
           $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->foreignId('bed_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('tenant_type', ['cash_student', 'nsfas', 'residential']);
            
            // Common fields
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            // Student fields
            $table->string('student_number')->nullable();
            
            // Residential fields
            $table->string('id_number')->nullable();
            
            // NSFAS fields
            $table->string('funder')->nullable();
            $table->string('merchant_name')->nullable();
            
            // Lease information
            $table->date('lease_start');
            $table->date('lease_end');
            
            // Financial
            $table->decimal('registration_fee', 10, 2)->default(0);
            $table->decimal('monthly_rent', 10, 2)->default(0);
            
            // File uploads
            $table->string('bank_statement_path')->nullable();
            $table->string('contract_path')->nullable();
            
            // Status
            $table->enum('status', ['active', 'vacating', 'vacated', 'suspended'])->default('active');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
