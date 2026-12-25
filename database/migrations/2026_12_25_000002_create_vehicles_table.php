<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['mobil', 'motor']);
            $table->string('category', 30);
            $table->string('name', 80);
            $table->unsignedSmallInteger('year');
            $table->string('color', 40)->nullable();
            $table->string('plate_number', 15)->unique();
            $table->char('plate_expiry', 5);
            $table->enum('transmission', ['manual', 'matic']);
            $table->unsignedTinyInteger('capacity');
            $table->enum('fuel_type', ['bensin', 'solar', 'listrik']);
            $table->unsignedSmallInteger('engine_cc')->nullable();
            $table->string('luggage', 80)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('price_per_day');
            $table->unsignedInteger('deposit_amount');
            $table->enum('status', ['available', 'rented', 'service'])->default('available');
            $table->string('service_note')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'status', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
