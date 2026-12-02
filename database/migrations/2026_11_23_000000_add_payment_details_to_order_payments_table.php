<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('order_payments', 'payment_amount')) {
                $table->decimal('payment_amount', 10, 2)->nullable();
            }
            if (! Schema::hasColumn('order_payments', 'payment_date')) {
                $table->date('payment_date')->nullable();
            }
            if (! Schema::hasColumn('order_payments', 'payment_method')) {
                $table->string('payment_method')->default('Cash');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            $table->dropColumn(['payment_amount', 'payment_date', 'payment_method']);
        });
    }
};
