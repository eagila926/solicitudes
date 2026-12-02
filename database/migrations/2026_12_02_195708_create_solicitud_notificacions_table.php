<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_notificaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aprobacion_id')
                ->constrained('solicitud_aprobaciones')
                ->restrictOnDelete();

            $table->string('destinatario', 255);

            $table->enum('evento', [
                'registro',
                'aprobacion',
                'rechazo',
            ]);

            $table->string('asunto', 255);

            $table->enum('estado', [
                'pendiente',
                'procesando',
                'enviado',
                'fallido',
            ])->default('pendiente');

            $table->unsignedInteger('intentos')->default(0);

            $table->text('error')->nullable();

            $table->dateTime('enviado_at')->nullable();
            $table->dateTime('proximo_intento_at')->nullable();

            $table->timestamps();

            $table->index(['estado', 'proximo_intento_at']);

            $table->unique(
                ['aprobacion_id', 'destinatario', 'evento'],
                'sn_aprobacion_destinatario_evento_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_notificaciones');
    }
};