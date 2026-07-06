<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicamentoTest extends TestCase
{
    use RefreshDatabase;

    public function test_medicamentos_form_can_be_rendered(): void
    {
        $response = $this->get(route('medicamentos.create'));

        $response->assertOk();
    }

    public function test_medicamentos_form_can_be_submitted(): void
    {
        $response = $this->post(route('medicamentos.store'), [
            'pais' => 'Ecuador',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'cajero' => 'maria.pluas@escollanos.com.ec',
            'medicamentos_solicitar' => 'Paracetamol 500mg x 2',
            'forma_pago' => 'Descuento a Rol',
            'proposito_mas_tres_unidades' => 'No aplica',
        ]);

        $response->assertRedirect(route('medicamentos.create'));

        $this->assertDatabaseHas('medicamentos', [
            'pais' => 'Ecuador',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'cajero' => 'maria.pluas@escollanos.com.ec',
            'forma_pago' => 'Descuento a Rol',
            'estado' => 'Pendiente',
        ]);
    }
}
