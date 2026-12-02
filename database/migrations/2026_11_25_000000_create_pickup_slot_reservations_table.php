<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_slot_reservations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('pickup_datetime')->unique();
            $table->foreignId('order_id')
                ->nullable()
                ->unique()
                ->constrained('bakery_orders', 'order_id')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_slot_reservations');
    }
};
