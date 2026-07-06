<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_vacaciones_form_can_be_rendered(): void
    {
        $response = $this->get(route('vacaciones.create'));

        $response->assertOk();
    }

    public function test_vacaciones_form_can_be_submitted(): void
    {
        $response = $this->post(route('vacaciones.store'), [
            'pais' => 'Ecuador',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'carlos.ayala@escollanos.com.ec',
            'fecha_desde' => '2026-07-06',
            'fecha_hasta' => '2026-07-10',
            'numero_dias_solicitados' => '5',
            'observaciones' => 'Vacaciones planificadas',
        ]);

        $response->assertRedirect(route('vacaciones.create'));

        $this->assertDatabaseHas('vacaciones', [
            'pais' => 'Ecuador',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'carlos.ayala@escollanos.com.ec',
            'estado' => 'Pendiente',
        ]);
    }

    public function test_vacaciones_accepts_colombia_supervisor_only_for_colombia(): void
    {
        $response = $this->post(route('vacaciones.store'), [
            'pais' => 'Colombia',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'ruby.rodriguez@escollanos.com.co',
            'fecha_desde' => '2026-07-06',
            'fecha_hasta' => '2026-07-10',
            'numero_dias_solicitados' => '5',
            'observaciones' => 'Vacaciones planificadas',
        ]);

        $response->assertRedirect(route('vacaciones.create'));

        $this->assertDatabaseHas('vacaciones', [
            'pais' => 'Colombia',
            'supervisor' => 'ruby.rodriguez@escollanos.com.co',
        ]);
    }
}
