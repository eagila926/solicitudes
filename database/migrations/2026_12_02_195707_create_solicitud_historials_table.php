<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_historiales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aprobacion_id')
                ->constrained('solicitud_aprobaciones')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('usuario_email', 255)->nullable();

            $table->string('accion', 50);

            $table->string('estado_anterior', 30)->nullable();
            $table->string('estado_nuevo', 30);

            $table->text('observacion')->nullable();

            $table->timestamps();

            $table->index(['aprobacion_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_historiales');
    }
};