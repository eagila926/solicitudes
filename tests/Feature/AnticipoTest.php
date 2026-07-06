<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnticipoTest extends TestCase
{
    use RefreshDatabase;

    public function test_anticipos_form_can_be_rendered(): void
    {
        $response = $this->get(route('anticipos.create'));

        $response->assertOk();
    }

    public function test_anticipos_form_can_be_submitted(): void
    {
        $response = $this->post(route('anticipos.store'), [
            'cedula' => '0102030405',
            'solicitante' => 'Juan Perez',
            'correo_solicitante' => 'juan@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'monto_solicitado' => '125.50',
            'motivo_solicitud' => 'Gastos personales urgentes',
            'banco' => 'Pichincha',
            'numero_cuenta' => '1234567890',
            'tipo_cuenta' => 'Ahorros',
            'pais' => 'Ecuador',
        ]);

        $response->assertRedirect(route('anticipos.create'));

        $this->assertDatabaseHas('anticipos', [
            'cedula' => '0102030405',
            'solicitante' => 'Juan Perez',
            'correo_solicitante' => 'juan@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'estado' => 'Pendiente',
        ]);
    }
}
