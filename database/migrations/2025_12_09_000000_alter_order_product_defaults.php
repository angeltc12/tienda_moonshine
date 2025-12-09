<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_product', function (Blueprint $table) {

            // quantity
            if (Schema::hasColumn('order_product', 'quantity')) {
                $table->integer('quantity')->default(1)->change();
            } else {
                $table->integer('quantity')->default(1);
            }

            // unit_price
            if (Schema::hasColumn('order_product', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->default(0)->change();
            } else {
                $table->decimal('unit_price', 10, 2)->default(0);
            }

            // subtotal
            if (Schema::hasColumn('order_product', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->change();
            } else {
                $table->decimal('subtotal', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {

            // Si quieres un rollback real:
            // (solo lo recomiendo si estás seguro del estado anterior)

            if (Schema::hasColumn('order_product', 'quantity')) {
                $table->integer('quantity')->default(null)->change();
            }

            if (Schema::hasColumn('order_product', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->default(null)->change();
            }

            if (Schema::hasColumn('order_product', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(null)->change();
            }
        });
    }
};
