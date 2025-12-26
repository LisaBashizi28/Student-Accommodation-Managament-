<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('batch_id')->unique();
            $table->date('reminder_date');
            $table->integer('total_recipients');
            $table->integer('sent_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->foreignId('sent_by')->constrained('users');
            $table->text('message_template')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_reminder_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained();
            $table->enum('status', ['sent', 'failed'])->default('sent');
            $table->string('channel'); // email, sms, whatsapp
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_reminder_logs');
        Schema::dropIfExists('payment_reminders');
    }
};