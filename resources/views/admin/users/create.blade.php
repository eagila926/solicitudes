<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Registrar usuario</title>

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
                --danger: #b42318;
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
                width: min(760px, calc(100% - 40px));
                margin: 0 auto;
                padding: 28px 0 48px;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                margin-bottom: 34px;
            }

            a {
                color: #254044;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-decoration: none;
                text-transform: uppercase;
            }

            h1 {
                margin: 0 0 10px;
                font-size: clamp(2.3rem, 6vw, 3.6rem);
                font-weight: 800;
                line-height: 0.95;
            }

            p {
                margin: 0 0 22px;
                color: var(--muted);
                line-height: 1.5;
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

            .form-shell {
                padding: 24px;
                border: 1px solid #ccd9d8;
                border-radius: 12px;
                background: var(--surface);
                box-shadow: 0 16px 34px rgba(8, 30, 31, 0.05);
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .field,
            .field--full {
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
            select {
                width: 100%;
                height: 44px;
                border: 1px solid #c8d7d5;
                border-radius: 8px;
                background: white;
                color: var(--ink);
                font: inherit;
                padding: 0 12px;
            }

            .checks {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .check {
                display: flex;
                min-height: 44px;
                align-items: center;
                gap: 10px;
                border: 1px solid #c8d7d5;
                border-radius: 8px;
                background: white;
                color: #193236;
                font-size: 0.9rem;
                font-weight: 700;
                letter-spacing: 0;
                padding: 0 12px;
                text-transform: none;
            }

            .check input {
                width: 18px;
                height: 18px;
                margin: 0;
            }

            .error {
                color: var(--danger);
                font-size: 0.8rem;
                font-weight: 700;
                line-height: 1.35;
            }

            .actions {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 24px;
                padding-top: 20px;
                border-top: 1px solid #d8e1df;
            }

            .button,
            button {
                display: inline-flex;
                min-height: 44px;
                align-items: center;
                justify-content: center;
                border-radius: 8px;
                font: inherit;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                padding: 0 18px;
                text-decoration: none;
                text-transform: uppercase;
            }

            .button {
                border: 1px solid #c8d7d5;
                background: white;
            }

            button {
                border: 1px solid var(--green);
                background: var(--green);
                color: white;
                cursor: pointer;
            }

            button:hover {
                background: var(--green-dark);
            }

            @media (max-width: 680px) {
                .page {
                    width: min(100% - 28px, 520px);
                    padding-top: 20px;
                }

                .topbar,
                .actions {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .checks {
                    grid-template-columns: 1fr;
                }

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
                <a href="{{ route('panel') }}">Volver al panel</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Cerrar sesion</button>
                </form>
            </header>

            <section aria-labelledby="form-title">
                <h1 id="form-title">Registrar usuario</h1>
                <p>Crea usuarios internos y asigna uno o varios roles.</p>
            </section>

            @if (session('status'))
                <p class="notice">{{ session('status') }}</p>
            @endif

            <form class="form-shell" method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nombre</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
                        @error('name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">Correo</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field field--full">
                        <label>Roles</label>
                        <div class="checks">
                            @foreach ($roles as $role)
                                <label class="check">
                                    <input
                                        name="roles[]"
                                        type="checkbox"
                                        value="{{ $role }}"
                                        @checked(in_array($role, old('roles', []), true))
                                    >
                                    {{ $role }}
                                </label>
                            @endforeach
                        </div>
                        @error('roles')
                            <span class="error">{{ $message }}</span>
                        @enderror
                        @error('roles.*')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Contrasena</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required>
                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirmar contrasena</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="actions">
                    <a class="button" href="{{ route('panel') }}">Cancelar</a>
                    <button type="submit">Guardar usuario</button>
                </div>
            </form>
        </main>
    </body>
</html>
