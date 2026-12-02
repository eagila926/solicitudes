<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_flujos', function (Blueprint $table) {
            $table->id();

            $table->string('pais', 50);
            $table->string('tipo', 50);
            $table->string('nombre', 150);

            $table->boolean('requiere_aprobacion')->default(true);
            $table->boolean('notificar_solicitante')->default(true);
            $table->boolean('activo')->default(true);

            $table->timestamps();

            $table->unique(['pais', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_flujos');
    }
};