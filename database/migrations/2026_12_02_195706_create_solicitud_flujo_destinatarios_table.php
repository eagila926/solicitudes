<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_flujo_destinatarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('flujo_id')
                ->constrained('solicitud_flujos')
                ->cascadeOnDelete();

            $table->string('nombre', 150);
            $table->string('email', 255);

            $table->enum('evento', [
                'aprobador',
                'registro',
                'aprobacion',
                'rechazo',
            ]);

            $table->boolean('activo')->default(true);

            $table->timestamps();

            $table->unique(
                ['flujo_id', 'email', 'evento'],
                'sfd_flujo_email_evento_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_flujo_destinatarios');
    }
};