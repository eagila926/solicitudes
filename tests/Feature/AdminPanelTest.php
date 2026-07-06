<?php

namespace Tests\Feature;

use App\Models\Anticipo;
use App\Models\Medicamento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_solicitudes_panel(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        Anticipo::create([
            'cedula' => '0912345678',
            'solicitante' => 'Ana Perez',
            'correo_solicitante' => 'ana@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'monto_solicitado' => 100,
            'motivo_solicitud' => 'Gastos personales',
            'banco' => 'Banco Demo',
            'numero_cuenta' => '123456',
            'tipo_cuenta' => 'Ahorros',
            'pais' => 'Ecuador',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($admin)->get(route('panel'));

        $response->assertOk();
        $response->assertSee('Solicitudes');
        $response->assertSee('Ana Perez');
        $response->assertSee('Anticipos');
    }

    public function test_panel_can_be_filtered_by_tipo(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        Medicamento::create([
            'pais' => 'Ecuador',
            'solicitante' => 'Luis Mora',
            'correo_solicitante' => 'luis@example.com',
            'cajero' => 'maria.pluas@escollanos.com.ec',
            'medicamentos_solicitar' => 'Paracetamol',
            'forma_pago' => 'Descuento a Rol',
            'proposito_mas_tres_unidades' => 'No aplica',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($admin)->get(route('panel', ['tipo' => 'medicamentos']));

        $response->assertOk();
        $response->assertSee('Luis Mora');
        $response->assertSee('Medicamentos');
    }

    public function test_admin_can_create_internal_users(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Nuevo Supervisor',
            'email' => 'supervisor@example.com',
            'role' => 'Supervisor',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertRedirect(route('admin.users.create'));

        $this->assertDatabaseHas('users', [
            'name' => 'Nuevo Supervisor',
            'email' => 'supervisor@example.com',
            'role' => 'Supervisor',
        ]);
    }

    public function test_non_admin_cannot_create_internal_users(): void
    {
        $supervisor = User::factory()->create([
            'role' => 'Supervisor',
            'password' => Hash::make('secret-password'),
        ]);

        $response = $this->actingAs($supervisor)->get(route('admin.users.create'));

        $response->assertForbidden();
    }
}
