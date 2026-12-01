<?php

namespace Tests\Feature;

use App\Models\Anticipo;
use App\Models\Medicamento;
use App\Models\Prestamo;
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
            'roles' => ['Supervisor', 'TTHH'],
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertRedirect(route('admin.users.create'));

        $this->assertDatabaseHas('users', [
            'name' => 'Nuevo Supervisor',
            'email' => 'supervisor@example.com',
            'role' => 'Supervisor,TTHH',
        ]);
    }

    public function test_tthh_can_view_anticipos_and_ecuador_prestamos(): void
    {
        $tthh = User::factory()->create([
            'role' => 'TTHH',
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

        Prestamo::create([
            'pais' => 'Ecuador',
            'nombre_completo' => 'Pedro Ecuador',
            'cedula' => '0911111111',
            'correo_electronico' => 'pedro@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '789',
            'estado' => 'Pendiente',
        ]);

        Prestamo::create([
            'pais' => 'Peru',
            'nombre_completo' => 'Pedro Peru',
            'cedula' => '0911111112',
            'correo_electronico' => 'pedro.peru@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '790',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($tthh)->get(route('panel'));

        $response->assertOk();
        $response->assertSee('Ana Perez');
        $response->assertSee('Pedro Ecuador');
        $response->assertDontSee('Pedro Peru');
    }

    public function test_gerente_can_view_ecuador_prestamos_but_not_anticipos(): void
    {
        $gerente = User::factory()->create([
            'role' => 'Gerente',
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

        Prestamo::create([
            'pais' => 'Ecuador',
            'nombre_completo' => 'Pedro Ecuador',
            'cedula' => '0911111111',
            'correo_electronico' => 'pedro@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '789',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($gerente)->get(route('panel'));

        $response->assertOk();
        $response->assertSee('Pedro Ecuador');
        $response->assertDontSee('Ana Perez');
        $response->assertDontSee('Anticipos');
    }

    public function test_tthh_peru_can_view_peru_anticipos_and_prestamos(): void
    {
        $gisella = User::factory()->create([
            'role' => ['TTHH Peru', 'Supervisor'],
        ]);

        Anticipo::create([
            'cedula' => '0912345678',
            'solicitante' => 'Ana Peru',
            'correo_solicitante' => 'ana.peru@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'monto_solicitado' => 100,
            'motivo_solicitud' => 'Gastos personales',
            'banco' => 'Banco Demo',
            'numero_cuenta' => '123456',
            'tipo_cuenta' => 'Ahorros',
            'pais' => 'Peru',
            'estado' => 'Pendiente',
        ]);

        Anticipo::create([
            'cedula' => '0912345679',
            'solicitante' => 'Ana Colombia',
            'correo_solicitante' => 'ana.colombia@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'monto_solicitado' => 100,
            'motivo_solicitud' => 'Gastos personales',
            'banco' => 'Banco Demo',
            'numero_cuenta' => '123457',
            'tipo_cuenta' => 'Ahorros',
            'pais' => 'Colombia',
            'estado' => 'Pendiente',
        ]);

        Prestamo::create([
            'pais' => 'Peru',
            'nombre_completo' => 'Pedro Peru',
            'cedula' => '0911111112',
            'correo_electronico' => 'pedro.peru@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '790',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($gisella)->get(route('panel'));

        $response->assertOk();
        $response->assertSee('Ana Peru');
        $response->assertSee('Pedro Peru');
        $response->assertDontSee('Ana Colombia');
    }

    public function test_tthh_colombia_can_view_colombia_anticipos_and_prestamos(): void
    {
        $ruby = User::factory()->create([
            'role' => ['TTHH Colombia', 'Supervisor'],
        ]);

        Anticipo::create([
            'cedula' => '0912345678',
            'solicitante' => 'Ana Colombia',
            'correo_solicitante' => 'ana.colombia@example.com',
            'tipo_solicitud' => 'Anticipo Sueldo',
            'monto_solicitado' => 100,
            'motivo_solicitud' => 'Gastos personales',
            'banco' => 'Banco Demo',
            'numero_cuenta' => '123456',
            'tipo_cuenta' => 'Ahorros',
            'pais' => 'Colombia',
            'estado' => 'Pendiente',
        ]);

        Prestamo::create([
            'pais' => 'Colombia',
            'nombre_completo' => 'Pedro Colombia',
            'cedula' => '0911111113',
            'correo_electronico' => 'pedro.colombia@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '791',
            'estado' => 'Pendiente',
        ]);

        Prestamo::create([
            'pais' => 'Peru',
            'nombre_completo' => 'Pedro Peru',
            'cedula' => '0911111112',
            'correo_electronico' => 'pedro.peru@example.com',
            'monto_solicitado' => 500,
            'motivo_prestamo' => 'Emergencia',
            'plazo_diferir' => '3 meses',
            'banco' => 'Banco Demo',
            'tipo_cuenta' => 'Ahorros',
            'numero_cuenta' => '790',
            'estado' => 'Pendiente',
        ]);

        $response = $this->actingAs($ruby)->get(route('panel'));

        $response->assertOk();
        $response->assertSee('Ana Colombia');
        $response->assertSee('Pedro Colombia');
        $response->assertDontSee('Pedro Peru');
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
