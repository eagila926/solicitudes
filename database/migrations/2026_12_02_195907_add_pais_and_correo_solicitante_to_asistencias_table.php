<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->string('pais', 50)
                ->nullable()
                ->after('id');

            $table->string('correo_solicitante', 255)
                ->nullable()
                ->after('nombre');

            $table->index('pais');
        });
    }

    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropIndex(['pais']);

            $table->dropColumn([
                'pais',
                'correo_solicitante',
            ]);
        });
    }
};