<?php

namespace App\Mail;

use App\Models\SolicitudNotificacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SolicitudEstadoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SolicitudNotificacion $notificacion
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->notificacion->asunto,
        );
    }

    public function content(): Content
    {
        $solicitud = $this->notificacion->aprobacion;

        $evento = $this->notificacion->evento;

        $esSolicitante = strtolower(
            trim($this->notificacion->destinatario)
        ) === strtolower(
            trim($solicitud->correo_solicitante)
        );

        $esAprobador = $solicitud->flujo
            ->aprobadores()
            ->where(
                'email',
                $this->notificacion->destinatario
            )
            ->exists();

        $estado = match ($evento) {
            'registro' => $solicitud->flujo->requiere_aprobacion
                ? 'Pendiente'
                : 'Registrada',
            'aprobacion' => 'Aprobada',
            'rechazo' => 'Rechazada',
            default => 'Registrada',
        };

        $mensaje = match ($evento) {

            'registro' => $esSolicitante
                ? 'Tu solicitud ha sido registrada correctamente.'
                : 'Se ha registrado una nueva solicitud.',

            'aprobacion' => $esSolicitante
                ? 'Tu solicitud ha sido aprobada correctamente.'
                : 'Se ha aprobado una solicitud que requiere tu conocimiento o gestión.',

            'rechazo' => $esSolicitante
                ? 'Tu solicitud ha sido rechazada.'
                : 'Se ha rechazado una solicitud.',

            default => 'Se ha actualizado una solicitud.',
        };

        return new Content(
            view: 'emails.solicitudes.estado',
            with: [
                'solicitud' => $solicitud,
                'evento' => $evento,
                'estado' => $estado,
                'mensaje' => $mensaje,
                'esSolicitante' => $esSolicitante,
                'esAprobador' => $esAprobador,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
