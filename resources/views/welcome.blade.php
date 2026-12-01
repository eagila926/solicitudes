<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Solicitudes Escollanos</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        <style>
            :root {
                --ink: #06191a;
                --muted: #4b5f63;
                --line: #d6e1df;
                --green: #07823f;
                --green-soft: #effbf6;
                --pink: #e6007e;
                --surface: rgba(255, 255, 255, 0.86);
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

            a {
                color: inherit;
                text-decoration: none;
            }

            .page {
                width: min(1046px, calc(100% - 40px));
                margin: 0 auto;
                padding: 18px 0 56px;
            }

            .brand {
                display: flex;
                justify-content: center;
                margin-bottom: 54px;
            }

            .session-link {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                float: right;
                min-height: 34px;
                margin-top: 2px;
                padding: 0 12px;
                border: 1px solid var(--line);
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.74);
                color: #254044;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .brand__mark {
                display: grid;
                grid-template-columns: 42px auto;
                align-items: center;
                gap: 8px;
            }

            .brand__symbol {
                width: 42px;
                height: 42px;
            }

            .brand__name {
                color: var(--green);
                font-size: clamp(2rem, 4vw, 3.2rem);
                font-weight: 700;
                line-height: 0.84;
                letter-spacing: -0.03em;
            }

            .brand__name small {
                margin-left: 2px;
                color: #43a662;
                font-size: 0.35em;
                font-weight: 500;
                letter-spacing: 0;
            }

            .brand__tagline {
                color: var(--pink);
                font-size: clamp(0.78rem, 1.8vw, 1.08rem);
                font-weight: 600;
                line-height: 1;
            }

            .hero {
                max-width: 760px;
                margin-bottom: 54px;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                min-height: 20px;
                margin-bottom: 22px;
                padding: 3px 10px;
                border: 1px solid var(--line);
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.58);
                color: #52676a;
                font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                font-size: 0.62rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
            }

            .eyebrow::before {
                content: '';
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: var(--green);
            }

            h1 {
                max-width: 700px;
                margin: 0 0 22px;
                font-size: clamp(3.4rem, 9vw, 5.1rem);
                font-weight: 800;
                line-height: 0.9;
                letter-spacing: -0.055em;
            }

            .gradient-word {
                display: block;
                color: transparent;
                background: linear-gradient(90deg, #07823f 0%, #738660 36%, #b2668b 68%, var(--pink) 100%);
                -webkit-background-clip: text;
                background-clip: text;
            }

            .lead {
                max-width: 600px;
                margin: 0;
                color: #344f55;
                font-size: 1.02rem;
                line-height: 1.55;
            }

            .cards {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }

            .request-card {
                display: flex;
                min-height: 280px;
                flex-direction: column;
                padding: 22px;
                border: 1px solid #ccd9d8;
                border-radius: 16px;
                background: var(--surface);
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
                transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
            }

            .request-card:hover,
            .request-card:focus-visible {
                border-color: color-mix(in srgb, var(--accent) 48%, #ccd9d8);
                box-shadow: 0 22px 38px rgba(8, 30, 31, 0.08);
                transform: translateY(-3px);
                outline: none;
            }

            .request-card--disabled {
                opacity: 0.65;
                cursor: default;
            }

            .request-card--disabled:hover {
                transform: none;
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
                border-color: #ccd9d8;
            }

            .request-card__top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 18px;
                margin-bottom: 28px;
            }

            .request-card__icon {
                display: grid;
                width: 38px;
                height: 38px;
                place-items: center;
                border: 1px solid color-mix(in srgb, var(--accent) 24%, #d7e3e1);
                border-radius: 14px;
                background: color-mix(in srgb, var(--accent) 8%, white);
                color: var(--accent);
            }

            .request-card__code {
                color: #152e32;
                font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                font-size: 0.61rem;
                font-weight: 700;
                letter-spacing: 0.1em;
            }

            .request-card h2 {
                margin: 0 0 10px;
                font-size: 1.28rem;
                font-weight: 700;
                letter-spacing: -0.04em;
            }

            .request-card p {
                margin: 0;
                color: #40575d;
                font-size: 0.82rem;
                line-height: 1.55;
            }

            .request-card__action {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                margin-top: auto;
                padding-top: 22px;
                border-top: 1px solid #d8e1df;
                color: #001516;
                font-size: 0.68rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .request-card__arrow {
                display: grid;
                width: 28px;
                height: 28px;
                flex: 0 0 28px;
                place-items: center;
                border-radius: 50%;
                background: var(--accent);
                color: white;
            }

            .icon {
                width: 18px;
                height: 18px;
                fill: none;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 2;
            }

            @media (max-width: 900px) {
                .cards {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 640px) {
                .page {
                    width: min(100% - 28px, 460px);
                    padding-top: 18px;
                }

                .session-link {
                    float: none;
                    margin-bottom: 22px;
                }

                .brand {
                    margin-bottom: 44px;
                }

                .hero {
                    margin-bottom: 34px;
                }

                h1 {
                    font-size: clamp(3rem, 18vw, 4rem);
                }

                .cards {
                    grid-template-columns: 1fr;
                }

                .request-card {
                    min-height: 240px;
                    border-radius: 14px;
                }
            }
        </style>
    </head>
    <body>
        @php
            $requests = [
                [
                    'title' => 'Registro de asistencia',
                    'code' => 'REQ_AST_07',
                    'route' => 'asistencias.create',
                    'description' => 'Registra novedades de asistencia cuando exista olvido de marcación, trabajo externo, capacitación, soporte en campo, teletrabajo autorizado u otra justificación válida.',
                    'accent' => '#07823f',
                    'icon' => 'clipboard',
                ],
                [
                    'title' => 'Permiso',
                    'code' => 'REQ_PRM_01',
                    'route' => 'permisos.create',
                    'description' => 'Autorización formal para ausencias por asuntos personales.',
                    'accent' => '#07823f',
                    'icon' => 'calendar',
                ],
                [
                    'title' => 'Vacaciones',
                    'code' => 'REQ_VAC_02',
                    'route' => 'vacaciones.create',
                    'description' => 'Planifica y agenda tus días de descanso anual.',
                    'accent' => '#e6007e',
                    'icon' => 'plane',
                ],
                [
                    'title' => 'Medicamentos',
                    'code' => 'REQ_MED_03',
                    'route' => 'medicamentos.create',
                    'description' => 'Solicita medicamentos o registra requerimientos relacionados con salud ocupacional.',
                    'accent' => '#0b8f6d',
                    'icon' => 'pill',
                ],
                [
                    'title' => 'Teletrabajo',
                    'code' => 'REQ_TEL_04',
                    'route' => 'teletrabajos.create',
                    'description' => 'Gestiona jornadas remotas y deja constancia de las fechas autorizadas.',
                    'accent' => '#1f7a8c',
                    'icon' => 'laptop',
                ],
                [
                    'title' => 'Anticipos',
                    'code' => 'REQ_ANT_05',
                    'route' => 'anticipos.create',
                    'description' => 'Ingresa solicitudes de anticipo y da seguimiento al proceso de aprobación.',
                    'accent' => '#b26719',
                    'icon' => 'wallet',
                ],
                [
                    'title' => 'Prestamos',
                    'code' => 'REQ_PRE_06',
                    'route' => 'prestamos.create',
                    'description' => 'Registra pedidos de préstamo interno con la información necesaria para revisión.',
                    'accent' => '#6d5bd0',
                    'icon' => 'hand',
                ],
                [
                    'title' => 'Horas Extra',
                    'code' => 'REQ_HEX_08',
                    'route' => 'horasextras.create',
                    'description' => 'Reporta y solicita aprobación para horas adicionales de trabajo.',
                    'accent' => '#d92d20',
                    'icon' => 'clock',
                ],
            ];
        @endphp

        <main class="page">
            @auth
                <a class="session-link" href="{{ route('panel') }}">Panel interno</a>
            @else
                <a class="session-link" href="{{ route('login') }}">Ingreso interno</a>
            @endauth

            <header class="brand" aria-label="Escollanos Medicamentos Biologicos">
                <div class="brand__mark">
                    <svg class="brand__symbol" viewBox="0 0 56 52" aria-hidden="true">
                        <path d="M28 1 55 49H1L28 1Z" fill="#e6007e"/>
                        <path d="M28 13 38 31H18L28 13Z" fill="#fff"/>
                        <path d="M18 31h20L28 49 18 31Z" fill="#fff"/>
                        <path d="M19 31 10 49h18L19 31Z" fill="#07823f"/>
                        <path d="M37 31 28 49h18L37 31Z" fill="#07823f"/>
                        <path d="M28 13 18 31h20L28 13Z" fill="#fff"/>
                        <path d="M28 13 23 22h10L28 13Z" fill="#07823f"/>
                    </svg>
                    <div>
                        <div class="brand__name">Escollanos<small>Ltda.</small></div>
                        <div class="brand__tagline">Medicamentos Biologicos</div>
                    </div>
                </div>
            </header>

            <section class="hero" aria-labelledby="hero-title">
                <div class="eyebrow">Sistema Operativo · V1.0</div>
                <h1 id="hero-title">
                    Tus solicitudes,
                    <span class="gradient-word">en un solo lugar.</span>
                </h1>
                <p class="lead">Gestiona permisos, vacaciones, salud, teletrabajo y más con una experiencia clara, rápida y diseñada para el equipo Escollanos.</p>
            </section>

            <section class="cards" aria-label="Formularios disponibles">
                @foreach ($requests as $request)
                    @php($available = \Illuminate\Support\Facades\Route::has($request['route']))
                    @if ($available)
                        <a class="request-card" href="{{ route($request['route']) }}" style="--accent: {{ $request['accent'] }}" aria-label="Rellenar formulario de {{ $request['title'] }}">
                    @else
                        <div class="request-card request-card--disabled" style="--accent: {{ $request['accent'] }}" aria-disabled="true">
                    @endif
                        <div class="request-card__top">
                            <span class="request-card__icon" aria-hidden="true">
                                @switch($request['icon'])
                                    @case('clipboard')
                                        <svg class="icon" viewBox="0 0 24 24"><rect x="8" y="4" width="8" height="4" rx="1"/><path d="M9 6H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-2"/><path d="m9 14 2 2 4-5"/></svg>
                                        @break
                                    @case('calendar')
                                        <svg class="icon" viewBox="0 0 24 24"><path d="M8 2v4M16 2v4"/><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>
                                        @break
                                    @case('plane')
                                        <svg class="icon" viewBox="0 0 24 24"><path d="M2 16 22 4l-6 18-4-8-10 2Z"/><path d="m22 4-10 10"/></svg>
                                        @break
                                    @case('pill')
                                        <svg class="icon" viewBox="0 0 24 24"><path d="m10.5 20.5 10-10a4.2 4.2 0 0 0-6-6l-10 10a4.2 4.2 0 0 0 6 6Z"/><path d="m8.5 10.5 5 5"/></svg>
                                        @break
                                    @case('laptop')
                                        <svg class="icon" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="2"/><path d="M2 20h20"/></svg>
                                        @break
                                    @case('wallet')
                                        <svg class="icon" viewBox="0 0 24 24"><path d="M4 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a3 3 0 0 1-3-3V6a2 2 0 0 1 2-2h14"/><path d="M18 13h.01"/></svg>
                                        @break
                                    @case('hand')
                                        <svg class="icon" viewBox="0 0 24 24"><path d="M7 11V5a2 2 0 0 1 4 0v5"/><path d="M11 10V4a2 2 0 0 1 4 0v8"/><path d="M15 11V7a2 2 0 0 1 4 0v6c0 5-3 8-8 8h-1a6 6 0 0 1-5-3l-2-4a2 2 0 0 1 3.5-2l1.5 2"/></svg>
                                        @break
                                    @default
                                        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                @endswitch
                            </span>
                            <span class="request-card__code">{{ $request['code'] }}</span>
                        </div>

                        <h2>{{ $request['title'] }}</h2>
                        <p>{{ $request['description'] }}</p>

                        <span class="request-card__action">
                            {{ $available ? 'Rellenar formulario' : 'Próximamente' }}
                            <span class="request-card__arrow" aria-hidden="true">
                                <svg class="icon" viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M9 7h8v8"/></svg>
                            </span>
                        </span>
                    @if ($available)
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </section>
        </main>
    </body>
</html>
