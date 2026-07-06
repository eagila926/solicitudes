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
        Schema::table('permisos', function (Blueprint $table) {
            if (! Schema::hasColumn('permisos', 'pais')) {
                $table->string('pais')->after('id');
            }
        });

        Schema::table('medicamentos', function (Blueprint $table) {
            if (! Schema::hasColumn('medicamentos', 'pais')) {
                $table->string('pais')->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permisos', function (Blueprint $table) {
            if (Schema::hasColumn('permisos', 'pais')) {
                $table->dropColumn('pais');
            }
        });

        Schema::table('medicamentos', function (Blueprint $table) {
            if (Schema::hasColumn('medicamentos', 'pais')) {
                $table->dropColumn('pais');
            }
        });
    }
};
