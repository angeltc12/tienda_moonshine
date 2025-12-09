<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            // Asegura default 0
            $table->decimal('total_amount', 10, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            // Revertir a sin default (si alguna vez lo necesitas)
            $table->decimal('total_amount', 10, 2)->default(null)->change();
        });
    }
};
