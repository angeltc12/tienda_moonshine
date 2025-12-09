<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_product', function (Blueprint $table) {

            if (!Schema::hasColumn('order_product', 'quantity')) {
                $table->integer('quantity')->default(1);
            } else {
                $table->integer('quantity')->default(1)->change();
            }

            if (!Schema::hasColumn('order_product', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->default(0);
            } else {
                $table->decimal('unit_price', 10, 2)->default(0)->change();
            }

            if (!Schema::hasColumn('order_product', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0);
            } else {
                $table->decimal('subtotal', 10, 2)->default(0)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            // Normalmente no se revierten defaults en fix
        });
    }
};
