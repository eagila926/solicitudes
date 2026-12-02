<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicamentos', function (Blueprint $table) {
            $table->string('cajero', 255)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        if (DB::table('medicamentos')->whereNull('cajero')->exists()) {
            throw new \RuntimeException(
                'Existen solicitudes sin cajero. No se puede revertir la migración.'
            );
        }

        Schema::table('medicamentos', function (Blueprint $table) {
            $table->string('cajero', 255)
                ->nullable(false)
                ->change();
        });
    }
};