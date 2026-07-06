<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeletrabajoTest extends TestCase
{
    use RefreshDatabase;

    public function test_teletrabajos_form_can_be_rendered(): void
    {
        $response = $this->get(route('teletrabajos.create'));

        $response->assertOk();
    }

    public function test_teletrabajos_form_can_be_submitted(): void
    {
        $response = $this->post(route('teletrabajos.store'), [
            'pais' => 'Ecuador',
            'nombre_solicitante' => 'Ana Perez',
            'cedula' => '0102030405',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'carlos.ayala@escollanos.com.ec',
            'fecha_inicio' => '2026-07-03',
            'fecha_finalizacion' => '2026-07-05',
            'motivo' => 'Trabajo remoto por actividad planificada',
        ]);

        $response->assertRedirect(route('teletrabajos.create'));

        $this->assertDatabaseHas('teletrabajos', [
            'pais' => 'Ecuador',
            'nombre_solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'carlos.ayala@escollanos.com.ec',
            'estado' => 'Pendiente',
        ]);
    }

    public function test_teletrabajos_accepts_peru_supervisor_only_for_peru(): void
    {
        $response = $this->post(route('teletrabajos.store'), [
            'pais' => 'Peru',
            'nombre_solicitante' => 'Ana Perez',
            'cedula' => '0102030405',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'gisella.gonzalez@escollanos.com.pe',
            'fecha_inicio' => '2026-07-03',
            'fecha_finalizacion' => '2026-07-05',
            'motivo' => 'Trabajo remoto por actividad planificada',
        ]);

        $response->assertRedirect(route('teletrabajos.create'));

        $this->assertDatabaseHas('teletrabajos', [
            'pais' => 'Peru',
            'supervisor' => 'gisella.gonzalez@escollanos.com.pe',
        ]);
    }

    public function test_teletrabajos_rejects_supervisor_from_another_country(): void
    {
        $response = $this->from(route('teletrabajos.create'))->post(route('teletrabajos.store'), [
            'pais' => 'Peru',
            'nombre_solicitante' => 'Ana Perez',
            'cedula' => '0102030405',
            'correo_solicitante' => 'ana@example.com',
            'supervisor' => 'carlos.ayala@escollanos.com.ec',
            'fecha_inicio' => '2026-07-03',
            'fecha_finalizacion' => '2026-07-05',
            'motivo' => 'Trabajo remoto por actividad planificada',
        ]);

        $response->assertRedirect(route('teletrabajos.create'));
        $response->assertSessionHasErrors('supervisor');
    }
}
