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

            <section class="panel" aria-label="Listado de solicitudes">
                <div class="filters">
                    <form method="GET" action="{{ route('panel') }}">
                        <select name="tipo" aria-label="Filtrar por tipo de solicitud" onchange="this.form.submit()">
                            <option value="todos" @selected($tipoSeleccionado === 'todos')>Todas las solicitudes</option>
                            @foreach ($tiposSolicitud as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected($tipoSeleccionado === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </form>

                    <span class="badge">{{ $solicitudes->count() }} registros</span>
                </div>

                @if ($solicitudes->isEmpty())
                    <div class="empty">No hay solicitudes para el filtro seleccionado.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Solicitante</th>
                                    <th>Correo</th>
                                    <th>Pais</th>
                                    <th>Detalle</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($solicitudes as $solicitud)
                                    <tr>
                                        <td>{{ $solicitud['tipo'] }}</td>
                                        <td>{{ $solicitud['solicitante'] }}</td>
                                        <td>{{ $solicitud['correo'] }}</td>
                                        <td>{{ $solicitud['pais'] }}</td>
                                        <td>{{ $solicitud['detalle'] }}</td>
                                        <td><span class="badge">{{ $solicitud['estado'] }}</span></td>
                                        <td>{{ optional($solicitud['fecha'])->format('d/m/Y H:i') }}</td>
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
