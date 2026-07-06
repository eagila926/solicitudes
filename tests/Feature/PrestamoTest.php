<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrestamoTest extends TestCase
{
    use RefreshDatabase;

    public function test_prestamos_form_can_be_rendered(): void
    {
        $response = $this->get(route('prestamos.create'));

        $response->assertOk();
    }

    public function test_prestamos_form_can_be_submitted(): void
    {
        $response = $this->post(route('prestamos.store'), [
            'pais' => 'Ecuador',
            'nombre_completo' => 'Juan Perez',
            'cedula' => '0102030405',
            'correo_electronico' => 'juan@example.com',
            'monto_solicitado' => '500.00',
            'motivo_prestamo' => 'Gastos personales urgentes',
            'plazo_diferir' => '3 meses',
            'banco' => 'Pichincha',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '1234567890',
        ]);

        $response->assertRedirect(route('prestamos.create'));

        $this->assertDatabaseHas('prestamos', [
            'pais' => 'Ecuador',
            'nombre_completo' => 'Juan Perez',
            'cedula' => '0102030405',
            'correo_electronico' => 'juan@example.com',
            'tipo_cuenta' => 'Ahorros',
            'estado' => 'Pendiente',
        ]);
    }
}
