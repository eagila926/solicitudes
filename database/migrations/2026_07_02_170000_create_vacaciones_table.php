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
        if (Schema::hasTable('vacaciones')) {
            return;
        }

        Schema::create('vacaciones', function (Blueprint $table) {
            $table->id();
            $table->string('pais');
            $table->string('solicitante');
            $table->string('correo_solicitante');
            $table->string('supervisor');
            $table->date('fecha_desde');
            $table->date('fecha_hasta');
            $table->decimal('numero_dias_solicitados', 5, 1);
            $table->text('observaciones');
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacaciones');
    }
};
