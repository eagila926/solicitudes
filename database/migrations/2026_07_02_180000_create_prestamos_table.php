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
        if (Schema::hasTable('prestamos')) {
            return;
        }

        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->string('pais');
            $table->string('nombre_completo');
            $table->string('cedula', 20);
            $table->string('correo_electronico');
            $table->decimal('monto_solicitado', 10, 2);
            $table->text('motivo_prestamo');
            $table->string('plazo_diferir', 100);
            $table->string('banco');
            $table->string('tipo_cuenta');
            $table->string('numero_cuenta', 40);
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
