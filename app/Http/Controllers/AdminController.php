<?php

namespace App\Http\Controllers;

use App\Models\Anticipo;
use App\Models\Asistencia;
use App\Models\Medicamento;
use App\Models\Permiso;
use App\Models\Prestamo;
use App\Models\SolicitudAprobacion;
use App\Models\SolicitudFlujo;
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
        'prestamos' => 'Préstamos',
        'teletrabajos' => 'Teletrabajo',
        'vacaciones' => 'Vacaciones',
        'asistencias' => 'Registro de asistencia',
        'horasextras' => 'Horas extra',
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

        $estado = $request->query('estado', 'todos');

        $tiposSolicitud = $this->tiposSolicitudVisibles($user);

        $estadosSolicitud = [
            'pendiente' => 'Pendiente',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada',
            'registrada' => 'Registrada',
        ];

        if (
            $tipo !== 'todos' &&
            ! array_key_exists($tipo, $tiposSolicitud)
        ) {
            $tipo = 'todos';
        }

        if (
            $estado !== 'todos' &&
            ! array_key_exists($estado, $estadosSolicitud)
        ) {
            $estado = 'todos';
        }

        $todas = $this->solicitudes('todos', $user);

        $contadores = [
            'pendiente' => 0,
            'aprobada' => 0,
            'rechazada' => 0,
            'registrada' => 0,
        ];

        foreach ($todas as $solicitud) {

            $codigo = strtolower($solicitud['estado']);

            if (array_key_exists($codigo, $contadores)) {
                $contadores[$codigo]++;
            }
        }

        $solicitudes = $tipo === 'todos'
            ? $todas
            : $this->solicitudes($tipo, $user);

        if ($estado !== 'todos') {

            $solicitudes = $solicitudes
                ->filter(function ($solicitud) use ($estado) {

                    return strtolower(
                        $solicitud['estado']
                    ) === $estado;

                })
                ->values();
        }

        return view('panel', [
            'tipoSeleccionado' => $tipo,
            'estadoSeleccionado' => $estado,
            'tiposSolicitud' => $tiposSolicitud,
            'estadosSolicitud' => $estadosSolicitud,
            'solicitudes' => $solicitudes,
            'contadores' => $contadores,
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
        if ($user->hasRole('TTHH Colombia') && ! $user->hasRole('Admin')) {
            return $this->solicitudesColombia($tipo, $user);
        }
    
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

        /*
        |--------------------------------------------------------------------------
        | Flujos dinámicos de Colombia
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('TTHH Colombia')) {

            return SolicitudFlujo::query()
                ->where('pais', 'Colombia')
                ->where('activo', true)
                ->whereHas('destinatarios', function ($query) use ($user) {

                    $query->where(
                        'email',
                        strtolower(trim($user->email))
                    )
                    ->where('activo', true)
                    ->whereIn('evento', [
                        'aprobador',
                        'registro',
                    ]);

                })
                ->pluck('tipo')
                ->unique()
                ->values()
                ->all();
        }

        /*
        |--------------------------------------------------------------------------
        | Permisos existentes de otros países
        |--------------------------------------------------------------------------
        */

        $tipos = [];

        if ($user->hasRole('Supervisor')) {
            $tipos = array_merge($tipos, [
                'permisos',
                'teletrabajos',
                'vacaciones',
            ]);
        }

        if ($this->paisesSolicitudesDineroPermitidos($user) !== []) {
            $tipos = array_merge($tipos, [
                'anticipos',
                'prestamos',
            ]);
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


    private function solicitudesColombia(
        string $tipo,
        User $user
    ): Collection {

        $tiposPermitidos = $this->tiposPermitidos($user);

        $query = SolicitudAprobacion::query()
            ->with([
                'flujo',
                'solicitable',
                'aprobador',
            ])
            ->where('pais', 'Colombia')
            ->whereIn('tipo', $tiposPermitidos)
            ->whereHas('flujo', function ($query) use ($user) {

                $query->where('pais', 'Colombia')
                    ->where('activo', true)
                    ->whereHas('destinatarios', function ($query) use ($user) {

                        $query->where(
                            'email',
                            strtolower(trim($user->email))
                        )
                        ->where('activo', true)
                        ->whereIn('evento', [
                            'aprobador',
                            'registro',
                        ]);

                    });

            });

        if ($tipo !== 'todos') {
            $query->where('tipo', $tipo);
        }

        return $query
            ->latest()
            ->get()
            ->map(function (SolicitudAprobacion $solicitud) use ($user) {

                $original = $solicitud->solicitable;

                $detalle = match ($solicitud->tipo) {

                    'medicamentos' =>
                        $original?->medicamentos_solicitar ?? '',

                    'anticipos' =>
                        ($original?->tipo_solicitud ?? '')
                        .' - $'.number_format(
                            (float) $original?->monto_solicitado,
                            2
                        ),

                    'prestamos' =>
                        '$'.number_format(
                            (float) $original?->monto_solicitado,
                            2
                        )
                        .' - '.($original?->plazo_diferir ?? ''),

                    'permisos' =>
                        ($original?->forma_recuperar ?? '')
                        .' - '.($original?->fecha_permiso ?? ''),

                    'vacaciones' =>
                        ($original?->fecha_desde ?? '')
                        .' a '.($original?->fecha_hasta ?? ''),

                    'teletrabajos' =>
                        ($original?->fecha_inicio ?? '')
                        .' a '.($original?->fecha_finalizacion ?? ''),

                    'asistencias' =>
                        $original?->tipo_nombre ?? 'Asistencia registrada',

                    'horasextras' =>
                        ($original?->duracion ?? '')
                        .' - '
                        .($original?->motivo ?? ''),

                    default => 'Solicitud registrada',
                };

                return [
                    'id' => $solicitud->id,

                    'uuid' => $solicitud->uuid,

                    'tipo' => self::TIPOS_SOLICITUD[$solicitud->tipo]
                        ?? $solicitud->tipo,

                    'tipo_codigo' => $solicitud->tipo,

                    'solicitante' => $solicitud->nombre_solicitante,

                    'correo' => $solicitud->correo_solicitante,

                    'pais' => $solicitud->pais,

                    'estado' => $solicitud->estado_nombre,

                    'estado_codigo' => $solicitud->estado,

                    'detalle' => $detalle,

                    'fecha' => $solicitud->created_at,

                    'puede_resolver' =>
                        $solicitud->puedeResolver($user),

                    'requiere_aprobacion' =>
                        $solicitud->flujo->requiere_aprobacion,

                    'motivo_rechazo' =>
                        $solicitud->motivo_rechazo,

                    'fecha_resolucion' =>
                        $solicitud->fecha_resolucion,
                ];
            });
    }

}
