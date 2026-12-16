
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Detalle de solicitud | Escollanos</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800"
        rel="stylesheet"
    >

    <style>
        :root {
            --green: #07823f;
            --pink: #e6007e;
            --ink: #06191a;
            --muted: #40575d;
            --line: #d6e1df;
            --danger: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--ink);
            font-family: 'Instrument Sans', sans-serif;
            background: #f8fbfa;
        }

        .page {
            width: min(1050px, calc(100% - 40px));
            margin: auto;
            padding: 30px 0 60px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 32px;
        }

        .brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--green);
        }

        .eyebrow {
            color: var(--pink);
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        h1 {
            margin: 12px 0;
            font-size: clamp(1.8rem, 5vw, 3.2rem);
            letter-spacing: -.04em;
        }

        h2 {
            font-size: 1.15rem;
            margin: 0 0 20px;
        }

        .subtitle {
            color: var(--muted);
            margin-bottom: 24px;
        }

        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 8px 30px rgba(8,30,31,.04);
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            overflow-wrap: anywhere;
        }

        .field--full {
            grid-column: 1 / -1;
        }

        .field label,
        .field-title {
            font-size: .76rem;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
        }

        .field-value {
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .badge {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 700;
        }

        .badge--pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .badge--aprobada {
            background: #dcfce7;
            color: #166534;
        }

        .badge--rechazada {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge--registrada {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 18px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: white;
            color: var(--ink);
            text-decoration: none;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .button--approve {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        .button--reject {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        textarea {
            width: 100%;
            min-height: 110px;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            resize: vertical;
            font: inherit;
            margin: 10px 0;
        }

        .decision-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 20px;
        }

        .decision-box {
            border: 1px solid var(--line);
            padding: 20px;
            border-radius: 10px;
        }

        .decision-box h3 {
            margin-top: 0;
        }

        .decision-box button {
            width: 100%;
        }

        .alert {
            padding: 16px;
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fecaca;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .history-item {
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
            line-height: 1.6;
        }

        .history-item:last-child {
            border-bottom: 0;
        }

        .muted {
            color: var(--muted);
            font-size: .85rem;
        }

        @media(max-width: 720px) {
            .page {
                width: calc(100% - 24px);
            }

            .data-grid,
            .decision-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<main class="page">

    <header class="topbar">

        <div class="brand">Escollanos</div>

        <a href="{{ route('panel') }}" class="button">
            Volver al panel
        </a>

    </header>

    <span class="eyebrow">
        Gestión de solicitudes — Colombia
    </span>

    <h1>{{ $solicitud->flujo->nombre }}</h1>

    <div class="subtitle">

        Referencia:
        SOL-{{ str_pad($solicitud->id, 6, '0', STR_PAD_LEFT) }}

    </div>

    @if ($errors->any())

        <div class="alert" role="alert">

            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    {{-- INFORMACIÓN GENERAL --}}

    <section class="card">

        <h2>Información general</h2>

        <div class="data-grid">

            <div class="field">

                <span class="field-title">Solicitante</span>

                <div>{{ $solicitud->nombre_solicitante }}</div>

            </div>

            <div class="field">

                <span class="field-title">Correo electrónico</span>

                <div>{{ $solicitud->correo_solicitante }}</div>

            </div>

            <div class="field">

                <span class="field-title">País</span>

                <div>{{ $solicitud->pais }}</div>

            </div>

            <div class="field">

                <span class="field-title">Fecha de registro</span>

                <div>
                    {{ $solicitud->created_at->format('d/m/Y H:i') }}
                </div>

            </div>

            <div class="field">

                <span class="field-title">Estado</span>

                <div>

                    <span class="badge badge--{{ $solicitud->estado }}">

                        {{ $solicitud->estado_nombre }}

                    </span>

                </div>

            </div>

            @if ($solicitud->fecha_resolucion)

                <div class="field">

                    <span class="field-title">
                        Fecha de resolución
                    </span>

                    <div>
                        {{ $solicitud->fecha_resolucion->format('d/m/Y H:i') }}
                    </div>

                </div>

                <div class="field">

                    <span class="field-title">
                        Resuelto por
                    </span>

                    <div>
                        {{ $solicitud->aprobador?->name
                            ?? $solicitud->aprobador_email
                            ?? 'No disponible' }}
                    </div>

                </div>

            @endif

        </div>

    </section>

    {{-- DETALLE SEGÚN EL TIPO DE SOLICITUD --}}

    <section class="card">

        <h2>Detalle de la solicitud</h2>

        @php

            $campos = match ($solicitud->tipo) {

                'medicamentos' => [
                    'medicamentos_solicitar' =>
                        'Medicamentos solicitados',
                    'forma_pago' =>
                        'Forma de pago',
                    'proposito_mas_tres_unidades' =>
                        'Propósito de solicitar más de tres unidades',
                ],

                'anticipos' => [
                    'tipo_solicitud' => 'Tipo de solicitud',
                    'monto_solicitado' => 'Monto solicitado',
                ],

                'prestamos' => [
                    'monto_solicitado' => 'Monto solicitado',
                    'plazo_diferir' => 'Plazo para diferir',
                ],

                'permisos' => [
                    'fecha_permiso' => 'Fecha del permiso',
                    'forma_recuperar' => 'Forma de recuperación',
                ],

                'vacaciones' => [
                    'fecha_desde' => 'Fecha desde',
                    'fecha_hasta' => 'Fecha hasta',
                ],

                'teletrabajos' => [
                    'fecha_inicio' => 'Fecha de inicio',
                    'fecha_finalizacion' => 'Fecha de finalización',
                ],

                'asistencias' => [
                    'cedula' => 'Cédula',
                    'tipo_nombre' => 'Tipo de asistencia',
                    'fecha' => 'Fecha de asistencia',
                    'hora' => 'Hora de asistencia',
                ],

                'horasextras' => [
                    'cedula' => 'Cédula',
                    'supervisor' => 'Supervisor',
                    'fecha_trabajo' => 'Fecha de trabajo',
                    'hora_inicio' => 'Hora de inicio',
                    'hora_fin' => 'Hora de finalización',
                    'duracion' => 'Total de horas extra',
                    'motivo' => 'Motivo de las horas extra',
                ],

                default => [],
            };

        @endphp

        @if ($original)

            <div class="data-grid">

                @foreach ($campos as $campo => $etiqueta)

                    @php
                        $valor = $original->{$campo};
                    @endphp

                    <div class="field field--full">

                        <span class="field-title">
                            {{ $etiqueta }}
                        </span>

                        <div class="field-value">@if ($valor instanceof \DateTimeInterface){{ $valor->format('d/m/Y') }}@else{{ $valor ?? 'No especificado' }}@endif</div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="alert">
                No se encontró el registro original de la solicitud.
            </div>

        @endif

    </section>

    {{-- RESULTADO DE LA DECISIÓN --}}

    @if ($solicitud->motivo_rechazo)

        <section class="card">

            <h2>Motivo del rechazo</h2>

            <div class="field-value">{{ $solicitud->motivo_rechazo }}</div>

        </section>

    @endif

    @if ($solicitud->observaciones)

        <section class="card">

            <h2>Observaciones de aprobación</h2>

            <div class="field-value">{{ $solicitud->observaciones }}</div>

        </section>

    @endif

    {{-- ACCIONES DE APROBACIÓN --}}

    @if ($original && $solicitud->estaPendiente())

        @can('aprobar', $solicitud)

            <section class="card">

                <h2>Resolver solicitud</h2>

                <div class="decision-grid">

                    <div class="decision-box">

                        <h3 style="color:#07823f;">
                            Aprobar solicitud
                        </h3>

                        <form
                            method="POST"
                            action="{{ route('aprobaciones.aprobar', $solicitud) }}"
                            onsubmit="return confirm('¿Confirmas la aprobación de esta solicitud?');"
                        >

                            @csrf

                            <label for="observaciones">
                                Observaciones opcionales
                            </label>

                            <textarea
                                id="observaciones"
                                name="observaciones"
                                maxlength="2000"
                                placeholder="Ingrese una observación si es necesario."
                            >{{ old('observaciones') }}</textarea>

                            <button
                                class="button button--approve"
                                type="submit"
                            >
                                Confirmar aprobación
                            </button>

                        </form>

                    </div>

                    <div class="decision-box">

                        <h3 style="color:#b42318;">
                            Rechazar solicitud
                        </h3>

                        <form
                            method="POST"
                            action="{{ route('aprobaciones.rechazar', $solicitud) }}"
                            onsubmit="return confirm('¿Confirmas el rechazo de esta solicitud?');"
                        >

                            @csrf

                            <label for="motivo_rechazo">
                                Motivo obligatorio
                            </label>

                            <textarea
                                id="motivo_rechazo"
                                name="motivo_rechazo"
                                maxlength="2000"
                                placeholder="Indique el motivo del rechazo."
                                required
                            >{{ old('motivo_rechazo') }}</textarea>

                            <button
                                class="button button--reject"
                                type="submit"
                            >
                                Confirmar rechazo
                            </button>

                        </form>

                    </div>

                </div>

            </section>

        @endcan

    @endif

    {{-- HISTORIAL --}}

    <section class="card">

        <h2>Historial de la solicitud</h2>

        @forelse ($solicitud->historiales as $historial)

            <div class="history-item">

                <strong>
                    {{ ucfirst($historial->accion) }}
                </strong>

                <div class="muted">

                    {{ $historial->created_at->format('d/m/Y H:i') }}

                    ·

                    {{ $historial->usuario_email ?? 'Registro del solicitante' }}

                </div>

                <div>

                    @if ($historial->estado_anterior)

                        {{ ucfirst($historial->estado_anterior) }}

                        →

                    @endif

                    {{ ucfirst($historial->estado_nuevo) }}

                </div>

                @if ($historial->observacion)

                    <div class="field-value">{{ $historial->observacion }}</div>

                @endif

            </div>

        @empty

            <div class="muted">
                No existen registros de historial.
            </div>

        @endforelse

    </section>

</main>

</body>
</html>
