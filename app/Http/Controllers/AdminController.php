<?php

namespace App\Http\Controllers;

use App\Models\Anticipo;
use App\Models\Medicamento;
use App\Models\Permiso;
use App\Models\Prestamo;
use App\Models\Teletrabajo;
use App\Models\User;
use App\Models\Vacacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public const TIPOS_SOLICITUD = [
        'anticipos' => 'Anticipos',
        'medicamentos' => 'Medicamentos',
        'permisos' => 'Permisos',
        'prestamos' => 'Prestamos',
        'teletrabajos' => 'Teletrabajo',
        'vacaciones' => 'Vacaciones',
    ];

    public function index(Request $request): View
    {
        $tipo = $request->query('tipo', 'todos');

        if ($tipo !== 'todos' && ! array_key_exists($tipo, self::TIPOS_SOLICITUD)) {
            $tipo = 'todos';
        }

        return view('panel', [
            'tipoSeleccionado' => $tipo,
            'tiposSolicitud' => self::TIPOS_SOLICITUD,
            'solicitudes' => $this->solicitudes($tipo),
        ]);
    }

    public function createUser(): View
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        return view('admin.users.create', [
            'roles' => User::ROLES,
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.create')
            ->with('status', 'Usuario registrado correctamente.');
    }

    private function solicitudes(string $tipo): Collection
    {
        $solicitudes = collect();

        if ($tipo === 'todos' || $tipo === 'anticipos') {
            $solicitudes = $solicitudes->merge(Anticipo::query()->latest()->get()->map(fn (Anticipo $solicitud) => [
                'tipo' => 'Anticipos',
                'solicitante' => $solicitud->solicitante,
                'correo' => $solicitud->correo_solicitante,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->tipo_solicitud.' - $'.number_format((float) $solicitud->monto_solicitado, 2),
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($tipo === 'todos' || $tipo === 'medicamentos') {
            $solicitudes = $solicitudes->merge(Medicamento::query()->latest()->get()->map(fn (Medicamento $solicitud) => [
                'tipo' => 'Medicamentos',
                'solicitante' => $solicitud->solicitante,
                'correo' => $solicitud->correo_solicitante,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->forma_pago,
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($tipo === 'todos' || $tipo === 'permisos') {
            $solicitudes = $solicitudes->merge(Permiso::query()->latest()->get()->map(fn (Permiso $solicitud) => [
                'tipo' => 'Permisos',
                'solicitante' => $solicitud->solicitante,
                'correo' => $solicitud->correo,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->forma_recuperar.' - '.$solicitud->fecha_permiso,
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($tipo === 'todos' || $tipo === 'prestamos') {
            $solicitudes = $solicitudes->merge(Prestamo::query()->latest()->get()->map(fn (Prestamo $solicitud) => [
                'tipo' => 'Prestamos',
                'solicitante' => $solicitud->nombre_completo,
                'correo' => $solicitud->correo_electronico,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => '$'.number_format((float) $solicitud->monto_solicitado, 2).' - '.$solicitud->plazo_diferir,
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($tipo === 'todos' || $tipo === 'teletrabajos') {
            $solicitudes = $solicitudes->merge(Teletrabajo::query()->latest()->get()->map(fn (Teletrabajo $solicitud) => [
                'tipo' => 'Teletrabajo',
                'solicitante' => $solicitud->nombre_solicitante,
                'correo' => $solicitud->correo_solicitante,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->fecha_inicio.' a '.$solicitud->fecha_finalizacion,
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($tipo === 'todos' || $tipo === 'vacaciones') {
            $solicitudes = $solicitudes->merge(Vacacion::query()->latest()->get()->map(fn (Vacacion $solicitud) => [
                'tipo' => 'Vacaciones',
                'solicitante' => $solicitud->solicitante,
                'correo' => $solicitud->correo_solicitante,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->fecha_desde.' a '.$solicitud->fecha_hasta,
                'fecha' => $solicitud->created_at,
            ]));
        }

        return $solicitudes
            ->sortByDesc('fecha')
            ->values();
    }
}
