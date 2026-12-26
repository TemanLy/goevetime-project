<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 15)->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('vehicle_id')->constrained();
            $table->foreignId('location_id')->constrained();
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->date('return_date');
            $table->unsignedSmallInteger('duration_days');
            $table->enum('delivery_option', ['pickup', 'delivery']);
            $table->text('delivery_address')->nullable();
            $table->boolean('with_driver')->default(false);

            // Salinan data penyewa
            $table->string('customer_name', 100);
            $table->char('id_card_number', 16);
            $table->string('phone', 20);
            $table->string('email');
            $table->text('customer_address');
            $table->string('id_card_image');
            $table->string('driver_license_image')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('terms_accepted_at')->useCurrent();

            // Salinan harga
            $table->unsignedInteger('price_per_day');
            $table->unsignedInteger('driver_fee')->default(0);
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('deposit_amount')->default(0);
            $table->unsignedSmallInteger('unique_code');
            $table->unsignedInteger('total_price');

            // Status
            $table->enum('status', ['pending', 'paid', 'active', 'done', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['unpaid', 'waiting_verification', 'rejected', 'verified'])->default('unpaid');
            $table->dateTime('payment_deadline');
            $table->timestamp('cancelled_at')->nullable();
            $table->enum('cancel_reason', ['customer', 'admin', 'expired'])->nullable();
            $table->timestamp('handed_over_at')->nullable();
            $table->foreignId('handed_over_by')->nullable()->constrained('users');
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('returned_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['vehicle_id', 'pickup_date', 'return_date']);
            $table->index(['user_id', 'status']);
            $table->index(['status', 'payment_status']);
            $table->index('payment_deadline');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
