<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('moonshine_users', function (Blueprint $table) {
            // Agregamos el campo 'role' si no existe
            if (!Schema::hasColumn('moonshine_users', 'role')) {
                $table->string('role')->default('admin')->after('password');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('moonshine_users', function (Blueprint $table) {
            if (Schema::hasColumn('moonshine_users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
