<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Ingreso interno</title>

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
            }

            * {
                box-sizing: border-box;
            }

            body {
                display: grid;
                min-height: 100vh;
                margin: 0;
                place-items: center;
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

            .login {
                width: min(100% - 32px, 420px);
                padding: 24px;
                border: 1px solid #ccd9d8;
                border-radius: 16px;
                background: rgba(255, 255, 255, 0.9);
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
            }

            .brand {
                display: grid;
                grid-template-columns: 38px auto;
                align-items: center;
                gap: 8px;
                margin-bottom: 28px;
            }

            .brand svg {
                width: 38px;
                height: 38px;
            }

            .brand__name {
                color: var(--green);
                font-size: 1.75rem;
                font-weight: 700;
                line-height: 0.9;
            }

            .brand__tagline {
                color: var(--pink);
                font-size: 0.78rem;
                font-weight: 600;
                line-height: 1;
            }

            h1 {
                margin: 0 0 8px;
                font-size: 2rem;
                font-weight: 800;
                line-height: 1;
                letter-spacing: -0.04em;
            }

            .lead {
                margin: 0 0 24px;
                color: #40575d;
                font-size: 0.92rem;
                line-height: 1.5;
            }

            .field {
                display: flex;
                flex-direction: column;
                gap: 8px;
                margin-bottom: 16px;
            }

            label {
                color: #193236;
                font-size: 0.76rem;
                font-weight: 800;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            input {
                width: 100%;
                height: 44px;
                border: 1px solid #c8d7d5;
                border-radius: 8px;
                background: white;
                color: var(--ink);
                font: inherit;
                padding: 0 12px;
                outline: none;
            }

            input:focus {
                border-color: var(--green);
                box-shadow: 0 0 0 3px rgba(7, 130, 63, 0.12);
            }

            .remember {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 20px;
                color: #40575d;
                font-size: 0.9rem;
                font-weight: 600;
            }

            .remember input {
                width: 16px;
                height: 16px;
            }

            .error {
                color: var(--danger);
                font-size: 0.8rem;
                font-weight: 700;
                line-height: 1.35;
            }

            .actions {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding-top: 18px;
                border-top: 1px solid #d8e1df;
            }

            .back {
                color: #254044;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            button {
                display: inline-flex;
                min-height: 44px;
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 8px;
                background: var(--green);
                color: white;
                font: inherit;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                padding: 0 18px;
                text-transform: uppercase;
                cursor: pointer;
            }

            button:hover {
                background: var(--green-dark);
            }

            @media (max-width: 480px) {
                .actions {
                    align-items: stretch;
                    flex-direction: column-reverse;
                }

                button {
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <main class="login">
            <a class="brand" href="{{ url('/') }}" aria-label="Escollanos Medicamentos Biologicos">
                <svg viewBox="0 0 56 52" aria-hidden="true">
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
                    <div class="brand__tagline">Medicamentos Biologicos</div>
                </div>
            </a>

            <h1>Ingreso interno</h1>
            <p class="lead">Acceso para usuarios Admin, Supervisor y TTHH.</p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contrasena</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="remember">
                    <input name="remember" type="checkbox" value="1">
                    Recordar sesion
                </label>

                <div class="actions">
                    <a class="back" href="{{ url('/') }}">Volver</a>
                    <button type="submit">Ingresar</button>
                </div>
            </form>
        </main>
    </body>
</html>
