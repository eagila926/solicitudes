<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Panel administrador</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        <style>
            :root {
                --ink: #06191a;
                --muted: #40575d;
                --line: #d6e1df;
                --green: #07823f;
                --green-dark: #056632;
                --pink: #e6007e;
                --surface: rgba(255, 255, 255, 0.92);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                color: var(--ink);
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background:
                    linear-gradient(rgba(8, 30, 31, 0.035) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(8, 30, 31, 0.035) 1px, transparent 1px),
                    #f8fbfa;
                background-size: 44px 44px;
            }

            .page {
                width: min(1180px, calc(100% - 40px));
                margin: 0 auto;
                padding: 28px 0 48px;
            }

            .topbar,
            .header,
            .filters {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
            }

            .topbar {
                margin-bottom: 34px;
            }

            .brand {
                color: var(--green);
                font-size: 1.25rem;
                font-weight: 800;
                text-decoration: none;
            }

            .nav {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }

            .button,
            button {
                display: inline-flex;
                min-height: 40px;
                align-items: center;
                justify-content: center;
                border-radius: 8px;
                font: inherit;
                font-size: 0.76rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                padding: 0 14px;
                text-decoration: none;
                text-transform: uppercase;
                cursor: pointer;
            }

            .button {
                border: 1px solid #c8d7d5;
                background: white;
                color: #254044;
            }

            .button--primary {
                border-color: var(--green);
                background: var(--green);
                color: white;
            }

            button {
                border: 1px solid #c8d7d5;
                background: white;
                color: #254044;
            }

            .header {
                align-items: flex-end;
                margin-bottom: 22px;
            }

            .eyebrow {
                display: inline-flex;
                margin-bottom: 12px;
                color: var(--pink);
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.12em;
                text-transform: uppercase;
            }

            h1 {
                margin: 0 0 10px;
                font-size: clamp(2.4rem, 6vw, 4rem);
                font-weight: 800;
                line-height: 0.95;
            }

            p {
                margin: 0;
                color: var(--muted);
                line-height: 1.5;
            }

            .badge {
                display: inline-flex;
                min-height: 28px;
                align-items: center;
                border: 1px solid var(--line);
                border-radius: 999px;
                background: white;
                color: #254044;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                padding: 0 10px;
                text-transform: uppercase;
            }

            .panel {
                border: 1px solid #ccd9d8;
                border-radius: 12px;
                background: var(--surface);
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
                overflow: hidden;
            }

            .filters {
                padding: 16px;
                border-bottom: 1px solid #d8e1df;
            }

            select {
                min-width: 230px;
                height: 42px;
                border: 1px solid #c8d7d5;
                border-radius: 8px;
                background: white;
                color: var(--ink);
                font: inherit;
                padding: 0 12px;
            }

            .table-wrap {
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                min-width: 880px;
            }

            th,
            td {
                padding: 14px 16px;
                border-bottom: 1px solid #e2e9e7;
                text-align: left;
                vertical-align: top;
            }

            th {
                color: #52676a;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            td {
                color: #183236;
                font-size: 0.9rem;
            }

            .empty {
                padding: 34px 16px;
                color: var(--muted);
                text-align: center;
            }

            @media (max-width: 760px) {
                .page {
                    width: min(100% - 28px, 560px);
                    padding-top: 20px;
                }

                .topbar,
                .header,
                .filters {
                    align-items: flex-start;
                    flex-direction: column;
                }

                select,
                .filters form,
                .button,
                button {
                    width: 100%;
                }
            }

            .summary-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }

            .summary-card {
                padding: 20px;
                background: white;
                border: 1px solid #d6e1df;
                border-radius: 12px;
                text-decoration: none;
                color: var(--ink);
                transition: transform 180ms ease;
            }

            .summary-card:hover {
                transform: translateY(-3px);
            }

            .summary-card span {
                display: block;
                font-size: .8rem;
                font-weight: 700;
                color: var(--muted);
            }

            .summary-card strong {
                display: block;
                font-size: 2rem;
                margin-top: 8px;
            }

            .summary-card--pendiente strong {
                color: #a16207;
            }

            .summary-card--aprobada strong {
                color: #07823f;
            }

            .summary-card--rechazada strong {
                color: #b42318;
            }

            .summary-card--registrada strong {
                color: #2563eb;
            }

            .badge--pendiente {
                background: #fef3c7;
                color: #92400e;
                border-color: #fde68a;
            }

            .badge--aprobada {
                background: #dcfce7;
                color: #166534;
                border-color: #bbf7d0;
            }

            .badge--rechazada {
                background: #fee2e2;
                color: #b91c1c;
                border-color: #fecaca;
            }

            .badge--registrada {
                background: #dbeafe;
                color: #1d4ed8;
                border-color: #bfdbfe;
            }

            .notice {
                padding: 15px 18px;
                border-radius: 8px;
                background: #effbf6;
                color: #075e31;
                border: 1px solid #bfe8d5;
                margin-bottom: 20px;
            }

            .notice--error {
                background: #fef2f2;
                border-color: #fecaca;
                color: #b42318;
            }

            .filter-form {
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
            }

            .button--small {
                min-height: 34px;
                font-size: .68rem;
                padding: 0 10px;
                white-space: nowrap;
            }

            @media (max-width: 760px) {
                .summary-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 10px;
                }

                .summary-card {
                    padding: 15px;
                }

                .filter-form {
                    flex-direction: column;
                    width: 100%;
                }

                .filter-form select {
                    min-width: 0;
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <main class="page">
            <header class="topbar">
                <a class="brand" href="{{ url('/') }}">Escollanos</a>

                <nav class="nav" aria-label="Acciones internas">
                    @if (auth()->user()->hasRole('Admin'))
                        <a class="button button--primary" href="{{ route('admin.users.create') }}">Registrar usuario</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Cerrar sesion</button>
                    </form>
                </nav>
            </header>

            <section class="header" aria-labelledby="panel-title">
                <div>
                    <span class="eyebrow">Panel interno</span>
                    <h1 id="panel-title">Solicitudes</h1>
                    <p>Bienvenido, {{ auth()->user()->name }}. Consulta las solicitudes recibidas y filtralas por tipo.</p>
                </div>
                <span class="badge">{{ auth()->user()->displayRoles() }}</span>
            </section>

            @if (session('status'))
                <div class="notice" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="notice notice--error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <section class="summary-grid">

                @foreach ([
                    'pendiente' => 'Pendientes',
                    'aprobada' => 'Aprobadas',
                    'rechazada' => 'Rechazadas',
                    'registrada' => 'Registradas',
                ] as $codigo => $etiqueta)

                    <a
                        class="summary-card summary-card--{{ $codigo }}"
                        href="{{ route('panel', [
                            'tipo' => $tipoSeleccionado,
                            'estado' => $codigo,
                        ]) }}"
                    >
                        <span>{{ $etiqueta }}</span>
                        <strong>{{ $contadores[$codigo] ?? 0 }}</strong>
                    </a>

                @endforeach

            </section>
       
            <section class="panel" aria-label="Listado de solicitudes">

                <div class="filters">

                    <form
                        class="filter-form"
                        method="GET"
                        action="{{ route('panel') }}"
                    >

                        <select
                            name="tipo"
                            aria-label="Tipo de solicitud"
                            onchange="this.form.submit()"
                        >

                            <option value="todos"
                                @selected($tipoSeleccionado === 'todos')>
                                Todas las solicitudes
                            </option>

                            @foreach ($tiposSolicitud as $valor => $etiqueta)

                                <option value="{{ $valor }}"
                                    @selected($tipoSeleccionado === $valor)>

                                    {{ $etiqueta }}

                                </option>

                            @endforeach

                        </select>

                        <select
                            name="estado"
                            aria-label="Estado de la solicitud"
                            onchange="this.form.submit()"
                        >

                            <option value="todos"
                                @selected($estadoSeleccionado === 'todos')>
                                Todos los estados
                            </option>

                            @foreach ($estadosSolicitud as $valor => $etiqueta)

                                <option value="{{ $valor }}"
                                    @selected($estadoSeleccionado === $valor)>

                                    {{ $etiqueta }}

                                </option>

                            @endforeach

                        </select>

                    </form>

                    <span class="badge">
                        {{ $solicitudes->count() }} registros
                    </span>

                </div>

                @if ($solicitudes->isEmpty())

                    <div class="empty">
                        No hay solicitudes para los filtros seleccionados.
                    </div>

                @else

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>Referencia</th>
                                    <th>Tipo</th>
                                    <th>Solicitante</th>
                                    <th>Correo</th>
                                    <th>País</th>
                                    <th>Detalle</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($solicitudes as $solicitud)

                                    <tr>

                                        <td>
                                            @if (!empty($solicitud['uuid']))

                                                SOL-{{ str_pad(
                                                    $solicitud['id'],
                                                    6,
                                                    '0',
                                                    STR_PAD_LEFT
                                                ) }}

                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>{{ $solicitud['tipo'] }}</td>

                                        <td>{{ $solicitud['solicitante'] }}</td>

                                        <td>{{ $solicitud['correo'] }}</td>

                                        <td>{{ $solicitud['pais'] }}</td>

                                        <td>{{ $solicitud['detalle'] }}</td>

                                        <td>
                                            <span class="badge badge--{{ strtolower($solicitud['estado']) }}">

                                                {{ $solicitud['estado'] }}

                                            </span>
                                        </td>

                                        <td>
                                            {{ optional($solicitud['fecha'])->format('d/m/Y H:i') }}
                                        </td>

                                        <td>

                                            @if (!empty($solicitud['uuid']))

                                                <a
                                                    class="button button--small {{ !empty($solicitud['puede_resolver']) ? 'button--primary' : '' }}"
                                                    href="{{ route(
                                                        'aprobaciones.show',
                                                        ['solicitud' => $solicitud['uuid']]
                                                    ) }}"
                                                >

                                                    {{ !empty($solicitud['puede_resolver'])
                                                        ? 'Gestionar'
                                                        : 'Ver detalle' }}

                                                </a>

                                            @else

                                                <span>—</span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </section>

        </main>
    </body>
</html>
