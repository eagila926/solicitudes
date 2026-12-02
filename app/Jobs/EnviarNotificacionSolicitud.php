<?php

namespace App\Jobs;

use App\Mail\SolicitudEstadoMail;
use App\Models\SolicitudNotificacion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class EnviarNotificacionSolicitud implements
    ShouldQueue,
    ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    public int $timeout = 60;

    public int $uniqueFor = 600;

    public function __construct(
        public int $notificacionId
    ) {
    }

    public function uniqueId(): string
    {
        return 'solicitud-notificacion-'.$this->notificacionId;
    }

    public function handle(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Reservar la notificación
        |--------------------------------------------------------------------------
        */

        $notificacion = DB::transaction(function () {

            $registro = SolicitudNotificacion::query()
                ->whereKey($this->notificacionId)
                ->lockForUpdate()
                ->first();

            if (! $registro) {
                return null;
            }

            if (! $registro->puedeReintentarse()) {
                return null;
            }

            $registro->update([
                'estado' => SolicitudNotificacion::ESTADO_PROCESANDO,
                'intentos' => $registro->intentos + 1,
                'error' => null,
                'proximo_intento_at' => null,
            ]);

            return $registro->refresh();
        });

        if (! $notificacion) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Enviar correo
        |--------------------------------------------------------------------------
        */

        try {

            $notificacion->load([
                'aprobacion.flujo',
            ]);

            // Por ahora solamente Colombia.

            if ($notificacion->aprobacion->pais !== 'Colombia') {
                $notificacion->update([
                    'estado' => SolicitudNotificacion::ESTADO_FALLIDO,
                    'intentos' => SolicitudNotificacion::MAX_INTENTOS,
                    'error' => 'País no habilitado para notificaciones.',
                    'proximo_intento_at' => null,
                ]);

                return;
            }

            Mail::to($notificacion->destinatario)
                ->send(
                    new SolicitudEstadoMail($notificacion)
                );

            /*
            |--------------------------------------------------------------------------
            | Registrar envío exitoso
            |--------------------------------------------------------------------------
            */

            $notificacion->update([
                'estado' => SolicitudNotificacion::ESTADO_ENVIADO,
                'enviado_at' => now(),
                'error' => null,
                'proximo_intento_at' => null,
            ]);

            Log::info('Notificación de solicitud procesada.', [
                'notificacion_id' => $notificacion->id,
                'aprobacion_id' => $notificacion->aprobacion_id,
                'mailer' => config('mail.default'),
            ]);

        } catch (Throwable $exception) {

            $this->registrarFallo(
                $notificacion,
                $exception
            );
        }
    }

    private function registrarFallo(
        SolicitudNotificacion $notificacion,
        Throwable $exception
    ): void {

        $intentos = $notificacion->intentos;

        $minutos = match ($intentos) {
            1 => 1,
            2 => 5,
            3 => 15,
            4 => 60,
            default => null,
        };

        $notificacion->update([
            'estado' => SolicitudNotificacion::ESTADO_FALLIDO,

            'error' => 'Error de procesamiento: '
                .class_basename($exception),

            'proximo_intento_at' =>
                $intentos < SolicitudNotificacion::MAX_INTENTOS
                && $minutos !== null
                    ? now()->addMinutes($minutos)
                    : null,
        ]);

        Log::error('Error al procesar notificación de solicitud.', [
            'notificacion_id' => $notificacion->id,
            'intento' => $intentos,
            'exception_type' => get_class($exception),
        ]);
    }
}
