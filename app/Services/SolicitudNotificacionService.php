<?php

namespace App\Services;

use App\Models\SolicitudAprobacion;
use App\Models\SolicitudNotificacion;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class SolicitudNotificacionService
{
    public function generar(
        SolicitudAprobacion $solicitud,
        string $evento
    ): void {
        if (! in_array($evento, [
            'registro',
            'aprobacion',
            'rechazo',
        ], true)) {
            throw new InvalidArgumentException(
                'Evento de notificación no válido.'
            );
        }

        $flujo = $solicitud->flujo;

        $destinatarios = collect();

        /*
        |--------------------------------------------------------------------------
        | Notificar al solicitante
        |--------------------------------------------------------------------------
        */

        if ($flujo->notificar_solicitante) {
            $destinatarios->push(
                $solicitud->correo_solicitante
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Destinatarios configurados para el evento
        |--------------------------------------------------------------------------
        */

        $destinatarios = $destinatarios->merge(
            $flujo->correosPorEvento($evento)
        );

        /*
        |--------------------------------------------------------------------------
        | Notificar aprobadores cuando se registra una solicitud
        |--------------------------------------------------------------------------
        */

        if (
            $evento === 'registro' &&
            $flujo->requiere_aprobacion
        ) {
            $destinatarios = $destinatarios->merge(
                $flujo->correosPorEvento('aprobador')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Normalizar y eliminar correos duplicados
        |--------------------------------------------------------------------------
        */

        $destinatarios = $destinatarios
            ->filter()
            ->map(fn ($email) => strtolower(trim($email)))
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Generar notificaciones pendientes
        |--------------------------------------------------------------------------
        */

        foreach ($destinatarios as $email) {

            Validator::make(
                ['email' => $email],
                ['email' => ['required', 'email', 'max:255']]
            )->validate();

            SolicitudNotificacion::firstOrCreate(
                [
                    'aprobacion_id' => $solicitud->id,
                    'destinatario' => $email,
                    'evento' => $evento,
                ],
                [
                    'asunto' => $this->generarAsunto(
                        $solicitud,
                        $evento
                    ),
                    'estado' => 'pendiente',
                    'intentos' => 0,
                    'proximo_intento_at' => now(),
                ]
            );
        }
    }

    private function generarAsunto(
        SolicitudAprobacion $solicitud,
        string $evento
    ): string {
        $nombre = $solicitud->flujo->nombre;

        $estado = match ($evento) {
            'registro' => 'Registrada',
            'aprobacion' => 'Aprobada',
            'rechazo' => 'Rechazada',
        };

        return sprintf(
            '[Escollanos %s] %s - %s #%d',
            $solicitud->pais,
            $nombre,
            $estado,
            $solicitud->id
        );
    }
}
