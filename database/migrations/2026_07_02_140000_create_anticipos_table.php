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
        Schema::create('anticipos', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 20);
            $table->string('solicitante');
            $table->string('correo_solicitante');
            $table->string('tipo_solicitud');
            $table->decimal('monto_solicitado', 10, 2);
            $table->text('motivo_solicitud');
            $table->string('banco');
            $table->string('numero_cuenta', 40);
            $table->string('tipo_cuenta');
            $table->string('pais');
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anticipos');
    }
};
