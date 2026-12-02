<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>{{ $notificacion->asunto }}</title>
</head>

<body style="margin:0; padding:0; background:#f1f5f4; font-family:Arial,sans-serif; color:#1f2937;">

@php
    $colores = match ($estado) {
        'Aprobada' => [
            'fondo' => '#dcfce7',
            'texto' => '#166534',
        ],
        'Rechazada' => [
            'fondo' => '#fee2e2',
            'texto' => '#b91c1c',
        ],
        'Pendiente' => [
            'fondo' => '#fef3c7',
            'texto' => '#92400e',
        ],
        default => [
            'fondo' => '#dbeafe',
            'texto' => '#1d4ed8',
        ],
    };

    $titulo = match ($evento) {
        'registro' => 'Solicitud registrada',
        'aprobacion' => 'Solicitud aprobada',
        'rechazo' => 'Solicitud rechazada',
        default => 'Notificación de solicitud',
    };
@endphp

<table role="presentation" width="100%"
       cellspacing="0" cellpadding="0"
       style="background:#f1f5f4; padding:24px 10px;">

    <tr>
        <td align="center">

            <table role="presentation" width="100%"
                   cellspacing="0" cellpadding="0"
                   style="max-width:620px; background:#ffffff; border:1px solid #d6e1df;">

                <!-- CABECERA -->

                <tr>
                    <td align="center"
                        style="background:#07823f; padding:30px 20px;">

                        <div style="font-size:34px; font-weight:bold; color:#ffffff;">
                            Escollanos
                        </div>

                        <div style="font-size:13px; color:#ffffff; margin-top:8px;">
                            Sistema de gestión de solicitudes
                        </div>

                    </td>
                </tr>

                <tr>
                    <td style="height:5px; background:#e6007e;">
                    </td>
                </tr>

                <!-- CONTENIDO -->

                <tr>
                    <td style="padding:32px 25px;">

                        <div style="font-size:11px; font-weight:bold; letter-spacing:2px; color:#07823f;">
                            ESCOLLANOS {{ strtoupper($solicitud->pais) }}
                        </div>

                        <h1 style="font-size:25px; color:#06191a; margin:15px 0 25px;">
                            {{ $titulo }}
                        </h1>

                        @if($esSolicitante)

                            <p style="font-size:15px; line-height:1.6;">
                                Hola,
                                <strong>{{ $solicitud->nombre_solicitante }}</strong>:
                            </p>

                        @else

                            <p style="font-size:15px; line-height:1.6;">
                                Estimado colaborador:
                            </p>

                        @endif

                        <p style="font-size:15px; line-height:1.6;">
                            {{ $mensaje }}
                        </p>

                        <!-- INFORMACIÓN DE LA SOLICITUD -->

                        <table role="presentation" width="100%"
                               cellspacing="0" cellpadding="10"
                               style="background:#f8fbfa; border:1px solid #d6e1df; font-size:14px; margin:25px 0;">

                            <tr>
                                <td style="border-bottom:1px solid #d6e1df;">
                                    Estado
                                </td>

                                <td align="right"
                                    style="border-bottom:1px solid #d6e1df;">

                                    <span style="background:{{ $colores['fondo'] }}; color:{{ $colores['texto'] }}; padding:7px 12px; border-radius:5px; font-weight:bold;">
                                        {{ $estado }}
                                    </span>

                                </td>
                            </tr>

                            <tr>
                                <td>Referencia</td>

                                <td align="right">
                                    <strong>
                                        SOL-{{ str_pad($solicitud->id, 6, '0', STR_PAD_LEFT) }}
                                    </strong>
                                </td>
                            </tr>

                            <tr>
                                <td>Tipo de solicitud</td>

                                <td align="right">
                                    {{ $solicitud->flujo->nombre }}
                                </td>
                            </tr>

                            <tr>
                                <td>Solicitante</td>

                                <td align="right">
                                    {{ $solicitud->nombre_solicitante }}
                                </td>
                            </tr>

                            <tr>
                                <td>País</td>

                                <td align="right">
                                    {{ $solicitud->pais }}
                                </td>
                            </tr>

                            <tr>
                                <td>Fecha de registro</td>

                                <td align="right">
                                    {{ $solicitud->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>

                            @if($evento !== 'registro' && $solicitud->fecha_resolucion)

                                <tr>
                                    <td>Fecha de resolución</td>

                                    <td align="right">
                                        {{ $solicitud->fecha_resolucion->format('d/m/Y H:i') }}
                                    </td>
                                </tr>

                            @endif

                        </table>

                        <!-- MOTIVO DE RECHAZO -->

                        @if($evento === 'rechazo' && $esSolicitante)

                            <div style="padding:18px; background:#fef2f2; border-left:4px solid #dc2626; margin:20px 0;">

                                <strong style="color:#991b1b;">
                                    Motivo del rechazo
                                </strong>

                                <p style="font-size:14px; line-height:1.6; margin-bottom:0;">
                                    {{ $solicitud->motivo_rechazo }}
                                </p>

                            </div>

                        @endif

                        <!-- OBSERVACIONES -->

                        @if($evento === 'aprobacion' && $esSolicitante && $solicitud->observaciones)

                            <div style="padding:18px; background:#effbf6; border-left:4px solid #07823f; margin:20px 0;">

                                <strong>Observaciones</strong>

                                <p style="font-size:14px; line-height:1.6;">
                                    {{ $solicitud->observaciones }}
                                </p>

                            </div>

                        @endif

                        <!-- ACCESO PARA APROBADORES -->

                        @if($evento === 'registro' && $esAprobador)

                            <p style="font-size:14px; line-height:1.6;">
                                Ingresa al sistema para revisar las solicitudes
                                asignadas y gestionar las decisiones correspondientes.
                            </p>

                            <table role="presentation" width="100%"
                                   cellspacing="0" cellpadding="0">

                                <tr>
                                    <td align="center"
                                        style="padding:20px 0;">

                                        <a href="{{ route('panel') }}"
                                           style="display:inline-block; background:#07823f; color:#ffffff; text-decoration:none; padding:14px 25px; border-radius:6px; font-size:14px; font-weight:bold;">

                                            Ingresar al panel administrativo

                                        </a>

                                    </td>
                                </tr>

                            </table>

                        @endif

                        <p style="font-size:14px; line-height:1.6; margin-top:30px;">
                            Atentamente,<br>
                            <strong>Escollanos {{ $solicitud->pais }}</strong>
                        </p>

                    </td>
                </tr>

                <!-- PIE DE PÁGINA -->

                <tr>
                    <td align="center"
                        style="background:#f1f5f4; padding:22px; font-size:12px; line-height:1.6; color:#64748b;">

                        Este mensaje ha sido generado automáticamente
                        por el sistema de gestión de solicitudes Escollanos.

                        <br><br>

                        Escollanos &copy; {{ date('Y') }}

                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>
