<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained()->onDelete('cascade');
            $table->string('apartment_number');
            $table->string('apartment_type');
            $table->integer('bedrooms');
            $table->decimal('price_per_month', 10, 2);
            $table->enum('status', ['vacant', 'occupied', 'maintenance', 'locked'])->default('vacant');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['apartment_number', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};