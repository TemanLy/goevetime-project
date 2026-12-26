<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained();
            $table->enum('method', ['bank_transfer', 'qris', 'ewallet']);
            $table->string('provider', 20)->nullable();
            $table->string('payer_name', 100);
            $table->unsignedInteger('amount');
            $table->string('proof_path');
            $table->string('proof_mime', 50);
            $table->unsignedInteger('proof_size');
            $table->timestamp('submitted_at')->useCurrent();
            $table->enum('status', ['waiting_verification', 'verified', 'rejected'])->default('waiting_verification');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->enum('rejection_reason', ['amount_mismatch', 'not_received', 'unreadable', 'other'])->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
