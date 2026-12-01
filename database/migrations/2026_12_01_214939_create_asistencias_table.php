<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('cedula', 20);
            $table->string('nombre', 150);

            $table->enum('tipo_asistencia', [
                'teletrabajo',
                'motorizados',
                'fuera_oficina'
            ]);

            $table->date('fecha');
            $table->time('hora');

            $table->timestamps();

            $table->index(['cedula', 'fecha']);
            $table->index(['fecha', 'tipo_asistencia']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};