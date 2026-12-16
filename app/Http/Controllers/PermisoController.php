<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SolicitudWorkflowService;
use Illuminate\Support\Facades\DB;

class PermisoController extends Controller
{
    public const PAISES = [
        'Ecuador',
        'Peru',
        'Colombia',
    ];

    public const SUPERVISORES_POR_PAIS = [
        'Ecuador' => [
            'carlos.ayala@escollanos.com.ec',
            'celia.moreta@escollanos.com.ec',
            'daisy.moposita@escollanos.com.ec',
            'diego.davila@escollanos.com.ec',
            'evelyn.garcia@escollanos.com.ec',
            'gabriela.febres@escollanos.com.ec',
            'jose.alvear@escollanos.com.ec',
            'pamela.torres@cam.med.ec',
            'samantha.jaramillo@escollanos.com.ec',
            'victor.paillacho@escollanos.com.ec',
            'blanca.gavilanez@escollanos.com.ec',
            'mariaelena.flores@escollanos.com',
        ],
        'Peru' => [
            'gisella.gonzalez@escollanos.com.pe',
        ],
        'Colombia' => [
            'ruby.rodriguez@escollanos.com.co',
        ],
    ];

    public const FORMAS_RECUPERAR = [
        'Permiso sin remuneracion',
        'Reposicion de tiempo',
        'Permiso IESS',
        'Permiso bonos especiales',
        'Permiso Cumpleaños',
    ];

    public function create(): View
    {
        return view('permisos.create', [
            'paises' => self::PAISES,
            'supervisoresPorPais' => self::SUPERVISORES_POR_PAIS,
            'formasRecuperar' => self::FORMAS_RECUPERAR,
        ]);
    }

    public function store(
        Request $request,
        SolicitudWorkflowService $workflow
    ): RedirectResponse
    {
        $validated = $request->validate([
            'pais' => ['required', 'in:'.implode(',', self::PAISES)],
            'solicitante' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255'],
            'supervisor' => ['required', 'email', function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                if (! in_array($value, self::SUPERVISORES_POR_PAIS[$request->input('pais')] ?? [], true)) {
                    $fail('El supervisor seleccionado no corresponde al pais elegido.');
                }
            }],
            'fecha_permiso' => ['required', 'date'],
            'hora_inicio_permiso' => ['required', 'date_format:H:i'],
            'hora_fin_permiso' => ['required', 'date_format:H:i', 'after:hora_inicio_permiso'],
            'motivo_permiso' => ['required', 'string', 'max:2000'],
            'forma_recuperar' => ['required', 'in:'.implode(',', self::FORMAS_RECUPERAR)],
            'detalle_recuperacion_tiempo' => ['required_if:forma_recuperar,Reposicion de tiempo', 'nullable', 'string', 'max:2000'],
        ], [
            'detalle_recuperacion_tiempo.required_if' => 'El detalle de recuperacion de tiempo es obligatorio cuando seleccionas Reposicion de tiempo.',
            'hora_fin_permiso.after' => 'La hora fin del permiso debe ser posterior a la hora de inicio.',
        ]);

        $validated['estado'] = 'Pendiente';

        DB::transaction(function () use ($validated, $workflow) {

            $permiso = Permiso::create($validated);

            if ($permiso->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $permiso,
                    tipo: 'permisos',
                    pais: $permiso->pais,
                    nombreSolicitante: $permiso->solicitante,
                    correoSolicitante: $permiso->correo
                );
            }

        }, 3);

        return redirect()
            ->route('permisos.create')
            ->with('status', 'Solicitud de permiso guardada correctamente.');
    }

}
