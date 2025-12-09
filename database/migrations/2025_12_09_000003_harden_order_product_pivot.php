<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Asegurar que exista la columna subtotal
        if (!Schema::hasColumn('order_product', 'subtotal')) {
            Schema::table('order_product', function (Blueprint $table) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('unit_price');
            });
        }

        // 2) Asegurar defaults y permitir NULL de forma segura
        // Requiere doctrine/dbal para change()
        Schema::table('order_product', function (Blueprint $table) {
            $table->decimal('unit_price', 10, 2)
                ->nullable()
                ->default(0)
                ->change();

            $table->decimal('subtotal', 10, 2)
                ->nullable()
                ->default(0)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            $table->decimal('unit_price', 10, 2)
                ->nullable(false)
                ->default(null)
                ->change();

            $table->decimal('subtotal', 10, 2)
                ->nullable(false)
                ->default(null)
                ->change();
        });
    }
};
