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

    private const PAISES_POR_ROL_SOLICITUDES_DINERO = [
        'TTHH' => 'Ecuador',
        'TTHH Peru' => 'Peru',
        'TTHH Colombia' => 'Colombia',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $tipo = $request->query('tipo', 'todos');
        $tiposSolicitud = $this->tiposSolicitudVisibles($user);

        if ($tipo !== 'todos' && ! array_key_exists($tipo, $tiposSolicitud)) {
            $tipo = 'todos';
        }

        return view('panel', [
            'tipoSeleccionado' => $tipo,
            'tiposSolicitud' => $tiposSolicitud,
            'solicitudes' => $this->solicitudes($tipo, $user),
        ]);
    }

    public function createUser(): View
    {
        abort_unless(auth()->user()?->hasRole('Admin'), 403);

        return view('admin.users.create', [
            'roles' => User::ROLES,
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->hasRole('Admin'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'distinct', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.create')
            ->with('status', 'Usuario registrado correctamente.');
    }

    private function solicitudes(string $tipo, User $user): Collection
    {
        $solicitudes = collect();

        if ($this->debeMostrar($tipo, 'anticipos', $user)) {
            $anticipos = Anticipo::query()->latest();

            if (! $user->hasRole('Admin')) {
                $anticipos->whereIn('pais', $this->paisesSolicitudesDineroPermitidos($user));
            }

            $solicitudes = $solicitudes->merge($anticipos->get()->map(fn (Anticipo $solicitud) => [
                'tipo' => 'Anticipos',
                'solicitante' => $solicitud->solicitante,
                'correo' => $solicitud->correo_solicitante,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => $solicitud->tipo_solicitud.' - $'.number_format((float) $solicitud->monto_solicitado, 2),
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($this->debeMostrar($tipo, 'medicamentos', $user)) {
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

        if ($this->debeMostrar($tipo, 'permisos', $user)) {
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

        if ($this->debeMostrar($tipo, 'prestamos', $user)) {
            $prestamos = Prestamo::query()->latest();

            if (! $user->hasRole('Admin')) {
                $prestamos->whereIn('pais', $this->paisesPrestamosPermitidos($user));
            }

            $solicitudes = $solicitudes->merge($prestamos->get()->map(fn (Prestamo $solicitud) => [
                'tipo' => 'Prestamos',
                'solicitante' => $solicitud->nombre_completo,
                'correo' => $solicitud->correo_electronico,
                'pais' => $solicitud->pais,
                'estado' => $solicitud->estado,
                'detalle' => '$'.number_format((float) $solicitud->monto_solicitado, 2).' - '.$solicitud->plazo_diferir,
                'fecha' => $solicitud->created_at,
            ]));
        }

        if ($this->debeMostrar($tipo, 'teletrabajos', $user)) {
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

        if ($this->debeMostrar($tipo, 'vacaciones', $user)) {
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

    /**
     * @return array<string, string>
     */
    private function tiposSolicitudVisibles(User $user): array
    {
        if ($user->hasRole('Admin')) {
            return self::TIPOS_SOLICITUD;
        }

        return array_intersect_key(self::TIPOS_SOLICITUD, array_flip($this->tiposPermitidos($user)));
    }

    private function debeMostrar(string $tipoSeleccionado, string $tipoSolicitud, User $user): bool
    {
        if ($tipoSeleccionado !== 'todos' && $tipoSeleccionado !== $tipoSolicitud) {
            return false;
        }

        return in_array($tipoSolicitud, $this->tiposPermitidos($user), true);
    }

    /**
     * @return list<string>
     */
    private function tiposPermitidos(User $user): array
    {
        if ($user->hasRole('Admin')) {
            return array_keys(self::TIPOS_SOLICITUD);
        }

        $tipos = [];

        if ($user->hasRole('Supervisor')) {
            $tipos = array_merge($tipos, ['permisos', 'teletrabajos', 'vacaciones']);
        }

        if ($this->paisesSolicitudesDineroPermitidos($user) !== []) {
            $tipos = array_merge($tipos, ['anticipos', 'prestamos']);
        }

        if ($user->hasRole('Gerente')) {
            $tipos[] = 'prestamos';
        }

        return array_values(array_unique($tipos));
    }

    /**
     * @return list<string>
     */
    private function paisesSolicitudesDineroPermitidos(User $user): array
    {
        $paises = [];

        foreach (self::PAISES_POR_ROL_SOLICITUDES_DINERO as $role => $pais) {
            if ($user->hasRole($role)) {
                $paises[] = $pais;
            }
        }

        return array_values(array_unique($paises));
    }

    /**
     * @return list<string>
     */
    private function paisesPrestamosPermitidos(User $user): array
    {
        $paises = $this->paisesSolicitudesDineroPermitidos($user);

        if ($user->hasRole('Gerente')) {
            $paises[] = 'Ecuador';
        }

        return array_values(array_unique($paises));
    }
}
