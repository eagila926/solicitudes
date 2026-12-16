<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Solicitud de horas extra | Escollanos</title>

    <style>
        :root {
            --green: #07823f;
            --pink: #e6007e;
            --ink: #06191a;
            --muted: #52676a;
            --line: #d6e1df;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: var(--ink);
            background:
                linear-gradient(rgba(8,30,31,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(8,30,31,.035) 1px, transparent 1px),
                #f8fbfa;
            background-size: 44px 44px;
        }

        .page {
            width: min(980px, calc(100% - 40px));
            margin: auto;
            padding: 30px 0 50px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .brand {
            font-size: 26px;
            color: var(--green);
            font-weight: bold;
            text-decoration: none;
        }

        .brand small {
            display: block;
            color: var(--pink);
            font-size: 11px;
        }

        h1 {
            font-size: clamp(30px, 6vw, 54px);
            letter-spacing: -1.5px;
            margin: 0 0 12px;
        }

        .lead {
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .card {
            padding: 28px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(8,30,31,.05);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            color: #193236;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #c8d7d5;
            border-radius: 8px;
            background: white;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid rgba(7,130,63,.18);
            border-color: var(--green);
        }

        .duration {
            padding: 22px;
            background: #effbf6;
            color: var(--green);
            border: 1px solid #bfe8d5;
            border-radius: 10px;
        }

        .duration strong {
            display: block;
            font-size: 32px;
            margin-top: 10px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 24px;
            margin-top: 24px;
            border-top: 1px solid var(--line);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 22px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: white;
            color: var(--ink);
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .primary {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        .notice {
            padding: 16px;
            background: #effbf6;
            color: #075e31;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #b42318;
            font-size: 13px;
        }

        .error-box {
            padding: 16px;
            background: #fef2f2;
            border-radius: 8px;
            color: #b42318;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .page {
                width: calc(100% - 24px);
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }

            .actions {
                flex-direction: column-reverse;
            }
        }
    </style>
</head>

<body>

<main class="page">

    <header class="topbar">

        <a href="{{ url('/') }}" class="brand">
            Escollanos
            <small>Medicamentos Biológicos</small>
        </a>

        <a href="{{ url('/') }}" class="button">
            Volver
        </a>

    </header>

    <h1>Solicitud de horas extra</h1>

    <p class="lead">
        Registra las horas adicionales trabajadas para su revisión
        y aprobación por Talento Humano.
    </p>

    @if(session('status'))
        <div class="notice" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-box" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form class="card"
          method="POST"
          action="{{ route('horasextras.store') }}">

        @csrf

        <div class="grid">

            <div class="field full">
                <label for="pais">País *</label>

                <select name="pais" id="pais" required>
                    @foreach($paises as $pais)
                        <option value="{{ $pais }}"
                            @selected(old('pais', 'Colombia') === $pais)>
                            {{ $pais }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="cedula">Cédula *</label>

                <input type="text"
                       id="cedula"
                       name="cedula"
                       maxlength="20"
                       value="{{ old('cedula') }}"
                       required>
            </div>

            <div class="field">
                <label for="solicitante">Nombres y apellidos *</label>

                <input type="text"
                       id="solicitante"
                       name="solicitante"
                       maxlength="255"
                       value="{{ old('solicitante') }}"
                       required>
            </div>

            <div class="field">
                <label for="correo_solicitante">Correo electrónico *</label>

                <input type="email"
                       id="correo_solicitante"
                       name="correo_solicitante"
                       maxlength="255"
                       value="{{ old('correo_solicitante') }}"
                       required>
            </div>

            <div class="field">

                <label for="supervisor">Supervisor *</label>

                <select name="supervisor" id="supervisor" required>

                    <option value="">Seleccione un supervisor</option>

                    @foreach($supervisores as $supervisor)

                        <option value="{{ $supervisor }}"
                            @selected(old('supervisor') === $supervisor)>

                            {{ $supervisor }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="field full">

                <label for="fecha_trabajo">Fecha de trabajo *</label>

                <input type="date"
                       id="fecha_trabajo"
                       name="fecha_trabajo"
                       value="{{ old('fecha_trabajo') }}"
                       required>

            </div>

            <div class="field">

                <label for="hora_inicio">Hora de inicio *</label>

                <input type="time"
                       id="hora_inicio"
                       name="hora_inicio"
                       value="{{ old('hora_inicio') }}"
                       required>

            </div>

            <div class="field">

                <label for="hora_fin">Hora de finalización *</label>

                <input type="time"
                       id="hora_fin"
                       name="hora_fin"
                       value="{{ old('hora_fin') }}"
                       required>

            </div>

            <div class="duration full" aria-live="polite">

                Total de horas extra

                <strong id="duracion">0 h 0 min</strong>

                <span id="duracion-error" class="error"></span>

            </div>

            <div class="field full">

                <label for="motivo">Motivo de las horas extra *</label>

                <textarea id="motivo"
                          name="motivo"
                          maxlength="2000"
                          required>{{ old('motivo') }}</textarea>

            </div>

        </div>

        <div class="actions">

            <a href="{{ url('/') }}" class="button">
                Cancelar
            </a>

            <button type="submit" class="button primary">
                Guardar solicitud
            </button>

        </div>

    </form>

</main>

<script>
    const inicio = document.getElementById('hora_inicio');
    const fin = document.getElementById('hora_fin');
    const duracion = document.getElementById('duracion');
    const error = document.getElementById('duracion-error');

    function calcularHoras() {

        duracion.textContent = '0 h 0 min';
        error.textContent = '';
        fin.setCustomValidity('');

        if (!inicio.value || !fin.value) {
            return;
        }

        const [hi, mi] = inicio.value.split(':').map(Number);
        const [hf, mf] = fin.value.split(':').map(Number);

        const minutos = (hf * 60 + mf) - (hi * 60 + mi);

        if (minutos <= 0) {
            const mensaje =
                'La hora final debe ser posterior a la hora inicial.';

            error.textContent = mensaje;
            fin.setCustomValidity(mensaje);

            return;
        }

        duracion.textContent =
            Math.floor(minutos / 60) + ' h ' +
            (minutos % 60) + ' min';
    }

    inicio.addEventListener('input', calcularHoras);
    fin.addEventListener('input', calcularHoras);

    calcularHoras();
</script>

</body>
</html>