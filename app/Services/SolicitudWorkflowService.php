<?php

namespace App\Services;

use App\Models\Anticipo;
use App\Models\Asistencia;
use App\Models\Medicamento;
use App\Models\Permiso;
use App\Models\Prestamo;
use App\Models\SolicitudAprobacion;
use App\Models\SolicitudFlujo;
use App\Models\SolicitudHistorial;
use App\Models\Teletrabajo;
use App\Models\User;
use App\Models\Vacacion;
use App\Models\HoraExtra;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use LogicException;

class SolicitudWorkflowService
{
    private const TIPOS_MODELOS = [
        'anticipos' => Anticipo::class,
        'asistencias' => Asistencia::class,
        'medicamentos' => Medicamento::class,
        'permisos' => Permiso::class,
        'prestamos' => Prestamo::class,
        'teletrabajos' => Teletrabajo::class,
        'vacaciones' => Vacacion::class,
        'horasextras' => HoraExtra::class,
    ];

    public function __construct(
        private SolicitudNotificacionService $notificaciones
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | Registrar solicitud
    |--------------------------------------------------------------------------
    */

    public function registrar(
        Model $solicitable,
        string $tipo,
        string $pais,
        string $nombreSolicitante,
        string $correoSolicitante
    ): ?SolicitudAprobacion {

        $pais = trim($pais);

        // Por ahora solo se habilita Colombia.
        if ($pais !== 'Colombia') {
            return null;
        }

        $modeloEsperado = self::TIPOS_MODELOS[$tipo] ?? null;

        if (
            ! $modeloEsperado ||
            ! ($solicitable instanceof $modeloEsperado)
        ) {
            throw new LogicException(
                'El modelo no corresponde al tipo de solicitud.'
            );
        }

        if (! $solicitable->exists) {
            throw new LogicException(
                'La solicitud debe estar guardada previamente.'
            );
        }

        $datos = Validator::make(
            [
                'nombre' => trim($nombreSolicitante),
                'correo' => strtolower(trim($correoSolicitante)),
            ],
            [
                'nombre' => ['required', 'string', 'max:255'],
                'correo' => ['required', 'email', 'max:255'],
            ]
        )->validate();

        return DB::transaction(function () use (
            $solicitable,
            $tipo,
            $pais,
            $datos
        ) {
            $original = $solicitable->newQuery()
                ->whereKey($solicitable->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($original->pais !== $pais) {
                throw new LogicException(
                    'El país de la solicitud no coincide.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Verificar si ya fue registrada
            |--------------------------------------------------------------------------
            */

            $existente = SolicitudAprobacion::query()
                ->where(
                    'solicitable_type',
                    $original->getMorphClass()
                )
                ->where(
                    'solicitable_id',
                    $original->getKey()
                )
                ->first();

            if ($existente) {
                return $existente;
            }

            /*
            |--------------------------------------------------------------------------
            | Buscar flujo activo
            |--------------------------------------------------------------------------
            */

            $flujo = SolicitudFlujo::buscarActivo(
                $pais,
                $tipo
            );

            if (! $flujo) {
                throw ValidationException::withMessages([
                    'pais' => 'No existe un flujo activo para esta solicitud.',
                ]);
            }

            if (
                $flujo->requiere_aprobacion &&
                ! $flujo->aprobadores()->exists()
            ) {
                throw ValidationException::withMessages([
                    'pais' => 'El flujo no tiene un aprobador configurado.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Crear registro de aprobación
            |--------------------------------------------------------------------------
            */

            $estado = $flujo->requiere_aprobacion
                ? SolicitudAprobacion::ESTADO_PENDIENTE
                : SolicitudAprobacion::ESTADO_REGISTRADA;

            $solicitud = SolicitudAprobacion::create([
                'flujo_id' => $flujo->id,
                'solicitable_type' => $original->getMorphClass(),
                'solicitable_id' => $original->getKey(),
                'pais' => $pais,
                'tipo' => $tipo,
                'nombre_solicitante' => $datos['nombre'],
                'correo_solicitante' => $datos['correo'],
                'estado' => $estado,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Registrar historial y generar notificaciones
            |--------------------------------------------------------------------------
            */

            $this->registrarHistorial(
                solicitud: $solicitud,
                accion: 'registro',
                estadoAnterior: null,
                estadoNuevo: $estado
            );

            $this->sincronizarEstadoOriginal($solicitud);

            $this->notificaciones->generar(
                $solicitud,
                'registro'
            );

            return $solicitud;
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | Aprobar solicitud
    |--------------------------------------------------------------------------
    */

    public function aprobar(
        SolicitudAprobacion $solicitud,
        User $usuario,
        ?string $observaciones = null
    ): SolicitudAprobacion {

        return $this->resolver(
            solicitud: $solicitud,
            usuario: $usuario,
            estadoNuevo: SolicitudAprobacion::ESTADO_APROBADA,
            motivoRechazo: null,
            observaciones: $observaciones
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Rechazar solicitud
    |--------------------------------------------------------------------------
    */

    public function rechazar(
        SolicitudAprobacion $solicitud,
        User $usuario,
        string $motivo
    ): SolicitudAprobacion {

        $motivo = trim($motivo);

        Validator::make(
            ['motivo_rechazo' => $motivo],
            [
                'motivo_rechazo' => [
                    'required',
                    'string',
                    'max:2000',
                ],
            ]
        )->validate();

        return $this->resolver(
            solicitud: $solicitud,
            usuario: $usuario,
            estadoNuevo: SolicitudAprobacion::ESTADO_RECHAZADA,
            motivoRechazo: $motivo,
            observaciones: null
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Procesar decisión
    |--------------------------------------------------------------------------
    */

    private function resolver(
        SolicitudAprobacion $solicitud,
        User $usuario,
        string $estadoNuevo,
        ?string $motivoRechazo,
        ?string $observaciones
    ): SolicitudAprobacion {

        return DB::transaction(function () use (
            $solicitud,
            $usuario,
            $estadoNuevo,
            $motivoRechazo,
            $observaciones
        ) {

            $solicitud = SolicitudAprobacion::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->pais !== 'Colombia') {
                throw new AuthorizationException(
                    'El flujo no está habilitado para este país.'
                );
            }

            if (! $solicitud->estaPendiente()) {
                throw ValidationException::withMessages([
                    'estado' => 'Esta solicitud ya fue resuelta.',
                ]);
            }

            if (! $solicitud->puedeResolver($usuario)) {
                throw new AuthorizationException(
                    'No tienes autorización para resolver esta solicitud.'
                );
            }

            $estadoAnterior = $solicitud->estado;

            $solicitud->update([
                'estado' => $estadoNuevo,
                'aprobador_id' => $usuario->id,
                'aprobador_email' => $usuario->email,
                'fecha_resolucion' => now(),
                'motivo_rechazo' => $motivoRechazo,
                'observaciones' => $observaciones,
            ]);

            $evento = $estadoNuevo ===
                SolicitudAprobacion::ESTADO_APROBADA
                    ? 'aprobacion'
                    : 'rechazo';

            $this->sincronizarEstadoOriginal($solicitud);

            $this->registrarHistorial(
                solicitud: $solicitud,
                accion: $evento,
                estadoAnterior: $estadoAnterior,
                estadoNuevo: $estadoNuevo,
                usuario: $usuario,
                observacion: $motivoRechazo ?? $observaciones
            );

            $this->notificaciones->generar(
                $solicitud,
                $evento
            );

            return $solicitud->refresh();

        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | Sincronizar estado con las tablas originales
    |--------------------------------------------------------------------------
    */

    private function sincronizarEstadoOriginal(
        SolicitudAprobacion $solicitud
    ): void {

        $original = $solicitud->solicitable;

        if (! $original) {
            throw new LogicException(
                'No se encontró la solicitud original.'
            );
        }

        // Asistencia no tiene proceso de aprobación.
        if ($original instanceof Asistencia) {
            return;
        }

        if (! array_key_exists(
            'estado',
            $original->getAttributes()
        )) {
            throw new LogicException(
                'La solicitud original no contiene el campo estado.'
            );
        }

        $estado = match ($solicitud->estado) {
            'pendiente' => 'Pendiente',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada',
            'registrada' => 'Registrada',
        };

        $original->estado = $estado;
        $original->save();
    }

    /*
    |--------------------------------------------------------------------------
    | Auditoría
    |--------------------------------------------------------------------------
    */

    private function registrarHistorial(
        SolicitudAprobacion $solicitud,
        string $accion,
        ?string $estadoAnterior,
        string $estadoNuevo,
        ?User $usuario = null,
        ?string $observacion = null
    ): void {

        SolicitudHistorial::create([
            'aprobacion_id' => $solicitud->id,
            'user_id' => $usuario?->id,
            'usuario_email' => $usuario?->email,
            'accion' => $accion,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $estadoNuevo,
            'observacion' => $observacion,
        ]);
    }
}
