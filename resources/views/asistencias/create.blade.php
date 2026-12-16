
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reporte de Asistencia | Escollanos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .container {
            max-width: 640px;
            margin: 30px auto;
        }

        .card {
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
        }

        .header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .brand {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1e5278;
        }

        h1 {
            font-size: 26px;
            margin: 12px 0;
        }

        .description {
            color: #64748b;
            line-height: 1.6;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .required {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        .form-control:focus {
            border-color: #1e5278;
            box-shadow: 0 0 0 3px rgba(30,82,120,.1);
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 14px;
        }

        .radio-option:has(input:checked) {
            border-color: #1e5278;
            background: #f0f6fa;
        }

        input[type="radio"] {
            accent-color: #1e5278;
            width: 18px;
            height: 18px;
            margin: 0;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: #1e5278;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-submit:hover {
            background: #163e5b;
        }

        .info {
            background: #f1f5f9;
            padding: 14px;
            border-radius: 8px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            display: block;
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 22px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                margin: 10px auto;
            }

            .card {
                padding: 22px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">

            <div class="brand">ESCOLLANOS</div>

            <h1>Reporte de asistencia</h1>

            <p class="description">
                Complete los siguientes campos para registrar
                su asistencia laboral.
            </p>

        </div>

        @if(session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('asistencias.store') }}">

            @csrf

            <div class="form-group">
                <label for="pais" class="form-label">
                    País <span class="required">*</span>
                </label>

                <select name="pais" id="pais" class="form-control" required>

                    <option value="">Seleccione un país</option>

                    @foreach ($paises as $pais)
                        <option value="{{ $pais }}"
                            @selected(old('pais') === $pais)>
                            {{ $pais === 'Peru' ? 'Perú' : $pais }}
                        </option>
                    @endforeach

                </select>

                @error('pais')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">

                <label for="cedula" class="form-label">
                    Cédula <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="cedula"
                    id="cedula"
                    class="form-control"
                    placeholder="Ingrese su número de cédula"
                    maxlength="20"
                    value="{{ old('cedula') }}"
                    required
                >

                @error('cedula')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>

            <div class="form-group">

                <label for="nombre" class="form-label">
                    Nombre y apellido
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    class="form-control"
                    placeholder="Ingrese sus nombres y apellidos"
                    maxlength="150"
                    value="{{ old('nombre', auth()->user()->name ?? '') }}"
                    required
                >

                @error('nombre')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>

            <div class="form-group">
                <label for="correo_solicitante" class="form-label">
                    Correo electrónico <span class="required">*</span>
                </label>

                <input
                    type="email"
                    name="correo_solicitante"
                    id="correo_solicitante"
                    class="form-control"
                    value="{{ old('correo_solicitante', auth()->user()?->email ?? '') }}"
                    placeholder="Ingrese su correo electrónico"
                    maxlength="255"
                    required
                >

                @error('correo_solicitante')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">

                <label class="form-label">
                    Reporta <span class="required">*</span>
                </label>

                @foreach($tipos as $valor => $nombre)

                    <label class="radio-option">

                        <input
                            type="radio"
                            name="tipo_asistencia"
                            value="{{ $valor }}"
                            @checked(old('tipo_asistencia') === $valor)
                            required
                        >

                        <span>{{ $nombre }}</span>

                    </label>

                @endforeach

                @error('tipo_asistencia')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>

            <div class="info">
                <strong>Fecha y hora de registro</strong>
                <p>
                    Se registrarán automáticamente
                    al enviar el formulario.
                </p>
            </div>

            <button type="submit" class="btn-submit">
                Registrar asistencia
            </button>

        </form>

    </div>

    <div class="footer">
        Escollanos &copy; {{ date('Y') }}
        | Sistema de gestión de solicitudes
    </div>

</div>

</body>
</html>
