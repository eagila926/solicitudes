
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Solicitud de Medicamentos</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        <style>
            :root {
                --ink: #06191a;
                --line: #d6e1df;
                --green: #07823f;
                --green-dark: #056632;
                --pink: #e6007e;
                --danger: #b42318;
                --surface: rgba(255, 255, 255, 0.9);
            }

            * {
                box-sizing: border-box;
            }

            [hidden] {
                display: none !important;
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
                width: min(980px, calc(100% - 40px));
                margin: 0 auto;
                padding: 28px 0 56px;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 36px;
            }

            .brand {
                display: grid;
                grid-template-columns: 34px auto;
                align-items: center;
                gap: 8px;
            }

            .brand__symbol {
                width: 34px;
                height: 34px;
            }

            .brand__name {
                color: var(--green);
                font-size: 1.6rem;
                font-weight: 700;
                line-height: 0.9;
            }

            .brand__tagline {
                color: var(--pink);
                font-size: 0.72rem;
                font-weight: 600;
                line-height: 1;
            }

            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #254044;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .back-link svg {
                width: 18px;
                height: 18px;
                fill: none;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 2;
            }

            .intro {
                margin-bottom: 24px;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                min-height: 20px;
                margin-bottom: 16px;
                padding: 3px 10px;
                border: 1px solid var(--line);
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.62);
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
                background: #0b8f6d;
            }

            h1 {
                margin: 0 0 12px;
                font-size: clamp(2.6rem, 7vw, 4.1rem);
                font-weight: 800;
                line-height: 0.92;
                letter-spacing: -0.05em;
            }

            .lead {
                max-width: 650px;
                margin: 0;
                color: #344f55;
                font-size: 1rem;
                line-height: 1.55;
            }

            .notice {
                margin: 0 0 18px;
                padding: 14px 16px;
                border: 1px solid #bfe8d5;
                border-radius: 8px;
                background: #effbf6;
                color: #075e31;
                font-size: 0.9rem;
                font-weight: 700;
            }

            .notice--error {
                background: #fef3f2;
                border-color: #fecdca;
                color: var(--danger);
            }

            .notice--error ul {
                padding-left: 20px;
                margin-bottom: 0;
            }

            .workflow-info {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 16px;
                border: 1px solid #bfe8d5;
                background: #effbf6;
                color: #075e31;
                border-radius: 8px;
                font-size: 0.88rem;
                line-height: 1.6;
            }

            .workflow-info svg {
                width: 21px;
                height: 21px;
                flex-shrink: 0;
                fill: none;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
                margin-top: 2px;
            }

            .workflow-info strong {
                display: block;
                margin-bottom: 4px;
            }

            .form-shell {
                padding: 24px;
                border: 1px solid #ccd9d8;
                border-radius: 16px;
                background: var(--surface);
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .field {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .field--full {
                grid-column: 1 / -1;
            }

            label {
                color: #193236;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.03em;
                text-transform: uppercase;
            }

            input,
            select,
            textarea {
                width: 100%;
                border: 1px solid #c8d7d5;
                border-radius: 8px;
                background: white;
                color: var(--ink);
                font: inherit;
                font-size: 0.95rem;
                outline: none;
                transition: border-color 160ms ease, box-shadow 160ms ease;
            }

            input,
            select {
                height: 44px;
                padding: 0 12px;
            }

            textarea {
                min-height: 110px;
                resize: vertical;
                padding: 12px;
            }

            input:focus,
            select:focus,
            textarea:focus {
                border-color: var(--green);
                box-shadow: 0 0 0 3px rgba(7, 130, 63, 0.12);
            }

            .error {
                color: var(--danger);
                font-size: 0.8rem;
                font-weight: 700;
                line-height: 1.35;
            }

            .field-help {
                color: #52676a;
                font-size: 0.8rem;
                line-height: 1.5;
            }

            .actions {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 24px;
                padding-top: 20px;
                border-top: 1px solid #d8e1df;
            }

            .button {
                display: inline-flex;
                min-height: 44px;
                align-items: center;
                justify-content: center;
                gap: 8px;
                border: 1px solid transparent;
                border-radius: 8px;
                padding: 0 18px;
                font: inherit;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                cursor: pointer;
            }

            .button--ghost {
                border-color: #c8d7d5;
                background: white;
                color: #254044;
            }

            .button--primary {
                background: var(--green);
                color: white;
            }

            .button--primary:hover {
                background: var(--green-dark);
            }

            .button--primary:disabled {
                opacity: 0.65;
                cursor: not-allowed;
            }

            .button svg {
                width: 17px;
                height: 17px;
                fill: none;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 2;
            }

            @media (max-width: 720px) {
                .page {
                    width: min(100% - 28px, 520px);
                    padding-top: 20px;
                }

                .topbar {
                    align-items: flex-start;
                    flex-direction: column;
                    margin-bottom: 30px;
                }

                .form-shell {
                    padding: 18px;
                    border-radius: 14px;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .actions {
                    flex-direction: column-reverse;
                }

                .button {
                    width: 100%;
                }
            }
        </style>
    </head>

    <body>

        <main class="page">

            <header class="topbar">

                <a class="brand"
                   href="{{ url('/') }}"
                   aria-label="Escollanos Medicamentos Biológicos">

                    <svg class="brand__symbol"
                         viewBox="0 0 56 52"
                         aria-hidden="true">

                        <path d="M28 1 55 49H1L28 1Z" fill="#e6007e"/>
                        <path d="M28 13 38 31H18L28 13Z" fill="#fff"/>
                        <path d="M18 31h20L28 49 18 31Z" fill="#fff"/>
                        <path d="M19 31 10 49h18L19 31Z" fill="#07823f"/>
                        <path d="M37 31 28 49h18L37 31Z" fill="#07823f"/>
                        <path d="M28 13 18 31h20L28 13Z" fill="#fff"/>
                        <path d="M28 13 23 22h10L28 13Z" fill="#07823f"/>

                    </svg>

                    <div>
                        <div class="brand__name">Escollanos</div>
                        <div class="brand__tagline">
                            Medicamentos Biológicos
                        </div>
                    </div>

                </a>

                <a class="back-link" href="{{ url('/') }}">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m12 19-7-7 7-7"/>
                        <path d="M19 12H5"/>
                    </svg>

                    Volver

                </a>

            </header>

            <section class="intro" aria-labelledby="form-title">

                <div class="eyebrow">REQ_MED_03</div>

                <h1 id="form-title">
                    Solicitud de medicamentos
                </h1>

                <p class="lead">
                    Completa los siguientes campos para registrar
                    tu solicitud de medicamentos.
                    Verifica que la información proporcionada sea correcta.
                </p>

            </section>

            {{-- MENSAJE DE ÉXITO --}}

            @if (session('status'))

                <p class="notice" role="status">
                    {{ session('status') }}
                </p>

            @endif

            {{-- ERRORES DE VALIDACIÓN --}}

            @if ($errors->any())

                <div class="notice notice--error" role="alert">

                    Por favor, revisa los siguientes campos:

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <form
                id="medicamentos-form"
                class="form-shell"
                method="POST"
                action="{{ route('medicamentos.store') }}"
            >

                @csrf

                <div class="form-grid">

                    {{-- PAÍS --}}

                    <div class="field field--full">

                        <label for="pais">
                            País *
                        </label>

                        <select id="pais" name="pais" required>

                            <option value="">
                                Selecciona un país
                            </option>

                            @foreach ($paises as $pais)

                                <option
                                    value="{{ $pais }}"
                                    @selected(old('pais') === $pais)
                                >
                                    {{ $pais === 'Peru' ? 'Perú' : $pais }}
                                </option>

                            @endforeach

                        </select>

                        @error('pais')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- INFORMACIÓN DEL FLUJO COLOMBIA --}}

                    <div
                        id="workflow-colombia"
                        class="field--full workflow-info"
                        @if(old('pais') !== 'Colombia') hidden @endif
                    >

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 11v5"/>
                            <path d="M12 7h.01"/>
                        </svg>

                        <div>

                            <strong>
                                Proceso de aprobación — Colombia
                            </strong>

                            Tu solicitud será enviada al responsable
                            de aprobación de Colombia.

                            Recibirás una notificación por correo
                            electrónico cuando se registre y cuando
                            sea aprobada o rechazada.

                        </div>

                    </div>

                    {{-- SOLICITANTE --}}

                    <div class="field">

                        <label for="solicitante">
                            Solicitante *
                        </label>

                        <input
                            id="solicitante"
                            name="solicitante"
                            type="text"
                            value="{{ old('solicitante') }}"
                            placeholder="Nombres y apellidos"
                            autocomplete="name"
                            maxlength="255"
                            required
                        >

                        @error('solicitante')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- CORREO ELECTRÓNICO --}}

                    <div class="field">

                        <label for="correo_solicitante">
                            Correo del solicitante *
                        </label>

                        <input
                            id="correo_solicitante"
                            name="correo_solicitante"
                            type="email"
                            value="{{ old('correo_solicitante') }}"
                            placeholder="correo@empresa.com"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >

                        <span
                            id="correo-help"
                            class="field-help"
                            @if(old('pais') !== 'Colombia') hidden @endif
                        >
                            Utilizaremos este correo para notificarte
                            el estado de tu solicitud.
                        </span>

                        @error('correo_solicitante')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- CAJERO: NO APLICA PARA COLOMBIA --}}

                    <div
                        class="field field--full"
                        id="campo-cajero"
                        @if(old('pais') === 'Colombia') hidden @endif
                    >

                        <label for="cajero">
                            Cajero de su provincia *
                        </label>

                        <select
                            id="cajero"
                            name="cajero"
                            @if(old('pais') === 'Colombia')
                                disabled
                            @else
                                required
                            @endif
                        >

                            <option value="">
                                Selecciona un cajero
                            </option>

                            @foreach ($cajeros as $cajero)

                                <option
                                    value="{{ $cajero }}"
                                    @selected(old('cajero') === $cajero)
                                >
                                    {{ $cajero }}
                                </option>

                            @endforeach

                        </select>

                        @error('cajero')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- MEDICAMENTOS --}}

                    <div class="field field--full">

                        <label for="medicamentos_solicitar">
                            Medicamentos a solicitar *
                        </label>

                        <textarea
                            id="medicamentos_solicitar"
                            name="medicamentos_solicitar"
                            placeholder="Detalla los medicamentos y las cantidades solicitadas."
                            maxlength="2000"
                            required
                        >{{ old('medicamentos_solicitar') }}</textarea>

                        @error('medicamentos_solicitar')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- FORMA DE PAGO --}}

                    <div class="field field--full">

                        <label for="forma_pago">
                            Forma de pago *
                        </label>

                        <select
                            id="forma_pago"
                            name="forma_pago"
                            required
                        >

                            <option value="">
                                Selecciona una opción
                            </option>

                            @foreach ($formasPago as $formaPago)

                                <option
                                    value="{{ $formaPago }}"
                                    @selected(old('forma_pago') === $formaPago)
                                >
                                    {{ $formaPago }}
                                </option>

                            @endforeach

                        </select>

                        @error('forma_pago')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- PROPÓSITO --}}

                    <div class="field field--full">

                        <label for="proposito_mas_tres_unidades">
                            Propósito si solicita más de 3 unidades *
                        </label>

                        <textarea
                            id="proposito_mas_tres_unidades"
                            name="proposito_mas_tres_unidades"
                            placeholder="Si no aplica, escribe No aplica."
                            maxlength="2000"
                            required
                        >{{ old('proposito_mas_tres_unidades') }}</textarea>

                        @error('proposito_mas_tres_unidades')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>

                {{-- BOTONES --}}

                <div class="actions">

                    <a
                        class="button button--ghost"
                        href="{{ url('/') }}"
                    >
                        Cancelar
                    </a>

                    <button
                        id="btn-submit"
                        class="button button--primary"
                        type="submit"
                    >

                        <span id="btn-submit-text">
                            Guardar solicitud
                        </span>

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>

                    </button>

                </div>

            </form>

        </main>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const pais = document.getElementById('pais');

                const campoCajero =
                    document.getElementById('campo-cajero');

                const cajero =
                    document.getElementById('cajero');

                const workflowColombia =
                    document.getElementById('workflow-colombia');

                const correoHelp =
                    document.getElementById('correo-help');

                const formulario =
                    document.getElementById('medicamentos-form');

                const botonEnviar =
                    document.getElementById('btn-submit');

                const textoBoton =
                    document.getElementById('btn-submit-text');

                function actualizarFormulario() {

                    const esColombia = pais.value === 'Colombia';

                    campoCajero.hidden = esColombia;

                    cajero.disabled = esColombia;

                    cajero.required = !esColombia;

                    workflowColombia.hidden = !esColombia;

                    correoHelp.hidden = !esColombia;

                    if (esColombia) {
                        cajero.value = '';
                    }
                }

                pais.addEventListener(
                    'change',
                    actualizarFormulario
                );

                // Aplicar la configuración inicial y restaurar
                // el comportamiento después de errores de validación.

                actualizarFormulario();

                // Reducir envíos accidentales por doble clic.

                formulario.addEventListener('submit', function (event) {

                    if (botonEnviar.disabled) {
                        event.preventDefault();
                        return;
                    }

                    botonEnviar.disabled = true;

                    textoBoton.textContent = 'Guardando...';

                });

                // Restaurar el botón si el navegador recupera
                // la página desde su historial.

                window.addEventListener('pageshow', function () {

                    botonEnviar.disabled = false;

                    textoBoton.textContent = 'Guardar solicitud';

                    actualizarFormulario();

                });

            });
        </script>

    </body>
</html>
