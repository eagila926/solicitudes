<?php

namespace App\Console\Commands;

use App\Jobs\EnviarNotificacionSolicitud;
use App\Models\SolicitudNotificacion;
use Illuminate\Console\Command;

class ProcesarNotificacionesSolicitudes extends Command
{
    protected $signature = 'solicitudes:notificaciones
                            {--limite=100 : Máximo de notificaciones por ejecución}';

    protected $description =
        'Procesa las notificaciones pendientes de Solicitudes Escollanos';

    public function handle(): int
    {
        $limite = max(
            1,
            min(500, (int) $this->option('limite'))
        );

        /*
        |--------------------------------------------------------------------------
        | Recuperar notificaciones interrumpidas
        |--------------------------------------------------------------------------
        */

        SolicitudNotificacion::query()
            ->where('estado', 'procesando')
            ->where('updated_at', '<=', now()->subMinutes(15))
            ->where(
                'intentos',
                '<',
                SolicitudNotificacion::MAX_INTENTOS
            )
            ->update([
                'estado' => 'fallido',
                'error' => 'Procesamiento interrumpido.',
                'proximo_intento_at' => now(),
            ]);

        SolicitudNotificacion::query()
            ->where('estado', 'procesando')
            ->where('updated_at', '<=', now()->subMinutes(15))
            ->where(
                'intentos',
                '>=',
                SolicitudNotificacion::MAX_INTENTOS
            )
            ->update([
                'estado' => 'fallido',
                'error' => 'Procesamiento interrumpido. Revisión manual requerida.',
                'proximo_intento_at' => null,
            ]);

        /*
        |--------------------------------------------------------------------------
        | Consultar notificaciones disponibles
        |--------------------------------------------------------------------------
        */

        $notificaciones = SolicitudNotificacion::query()
            ->whereIn('estado', [
                'pendiente',
                'fallido',
            ])
            ->where(
                'intentos',
                '<',
                SolicitudNotificacion::MAX_INTENTOS
            )
            ->where(function ($query) {

                $query->whereNull('proximo_intento_at')
                    ->orWhere(
                        'proximo_intento_at',
                        '<=',
                        now()
                    );
            })
            ->whereHas('aprobacion', function ($query) {
                $query->where('pais', 'Colombia');
            })
            ->orderBy('id')
            ->limit($limite)
            ->get();

        if ($notificaciones->isEmpty()) {

            $this->info(
                'No existen notificaciones pendientes.'
            );

            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | Despachar Jobs
        |--------------------------------------------------------------------------
        */

        foreach ($notificaciones as $notificacion) {

            EnviarNotificacionSolicitud::dispatch(
                $notificacion->id
            )->onQueue('solicitudes');

        }

        $this->info(
            'Notificaciones seleccionadas para despacho: '
            .$notificaciones->count()
        );

        return self::SUCCESS;
    }
}
