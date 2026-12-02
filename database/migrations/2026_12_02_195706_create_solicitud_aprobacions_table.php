<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_aprobaciones', function (Blueprint $table) {
            $table->id();

            $table->uuid('uuid')->unique();

            $table->foreignId('flujo_id')
                ->constrained('solicitud_flujos')
                ->restrictOnDelete();

            $table->morphs('solicitable');

            $table->string('pais', 50);
            $table->string('tipo', 50);

            $table->string('nombre_solicitante', 255);
            $table->string('correo_solicitante', 255);

            $table->enum('estado', [
                'pendiente',
                'aprobada',
                'rechazada',
                'registrada',
            ])->default('pendiente');

            $table->foreignId('aprobador_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('aprobador_email', 255)->nullable();

            $table->dateTime('fecha_resolucion')->nullable();

            $table->text('motivo_rechazo')->nullable();
            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->unique(
                ['solicitable_type', 'solicitable_id'],
                'sa_solicitable_unique'
            );

            $table->index(['pais', 'tipo', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_aprobaciones');
    }
};