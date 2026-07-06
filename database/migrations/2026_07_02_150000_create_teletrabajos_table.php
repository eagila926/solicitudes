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
        Schema::create('teletrabajos', function (Blueprint $table) {
            $table->id();
            $table->string('pais');
            $table->string('nombre_solicitante');
            $table->string('cedula', 20);
            $table->string('correo_solicitante');
            $table->string('supervisor');
            $table->date('fecha_inicio');
            $table->date('fecha_finalizacion');
            $table->text('motivo');
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teletrabajos');
    }
};
