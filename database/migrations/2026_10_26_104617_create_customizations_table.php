<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customizations')) {
            Schema::create('customizations', function (Blueprint $table) {
                $table->id('customization_id');
                $table->unsignedBigInteger('order_id')->unique();
                $table->string('custom_inscription')->nullable();
                $table->string('add_on_decorations')->nullable();
                $table->decimal('add_on_price', 10, 2)->default(0);
                $table->timestamps();
            });
        } else {
            if (! Schema::hasColumn('customizations', 'order_id')) {
                Schema::table('customizations', function (Blueprint $table) {
                    $table->unsignedBigInteger('order_id')->nullable()->unique();
                });
            }

            if (Schema::hasColumn('customizations', 'cake_product_id')) {
                Schema::table('customizations', function (Blueprint $table) {
                    $table->unsignedBigInteger('cake_product_id')->nullable()->change();
                });
            }

            foreach (['custom_inscription', 'add_on_decorations'] as $column) {
                if (Schema::hasColumn('customizations', $column)) {
                    Schema::table('customizations', function (Blueprint $table) use ($column) {
                        $table->string($column)->nullable()->change();
                    });
                }
            }
        }

        if (! Schema::hasForeignKey('customizations', ['order_id'])) {
            Schema::table('customizations', function (Blueprint $table) {
                $table->foreign('order_id')
                    ->references('order_id')
                    ->on('bakery_orders')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('customizations');
    }
};
