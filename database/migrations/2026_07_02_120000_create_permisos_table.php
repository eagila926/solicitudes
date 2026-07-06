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
        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('pais');
            $table->string('solicitante');
            $table->string('correo');
            $table->string('supervisor');
            $table->date('fecha_permiso');
            $table->time('hora_inicio_permiso');
            $table->time('hora_fin_permiso');
            $table->text('motivo_permiso');
            $table->string('forma_recuperar');
            $table->text('detalle_recuperacion_tiempo')->nullable();
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};
