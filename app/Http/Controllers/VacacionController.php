<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SolicitudWorkflowService;
use Illuminate\Support\Facades\DB;

class VacacionController extends Controller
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

    public function create(): View
    {
        return view('vacaciones.create', [
            'paises' => self::PAISES,
            'supervisoresPorPais' => self::SUPERVISORES_POR_PAIS,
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
            'correo_solicitante' => ['required', 'email', 'max:255'],
            'supervisor' => ['required', 'email', function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                if (! in_array($value, self::SUPERVISORES_POR_PAIS[$request->input('pais')] ?? [], true)) {
                    $fail('El supervisor seleccionado no corresponde al pais elegido.');
                }
            }],
            'fecha_desde' => ['required', 'date'],
            'fecha_hasta' => ['required', 'date', 'after_or_equal:fecha_desde'],
            'numero_dias_solicitados' => ['required', 'numeric', 'min:0.5', 'max:365'],
            'observaciones' => ['required', 'string', 'max:2000'],
        ], [
            'fecha_hasta.after_or_equal' => 'La fecha hasta debe ser igual o posterior a la fecha desde.',
            'numero_dias_solicitados.numeric' => 'El numero de dias solicitados debe ser un numero.',
            'numero_dias_solicitados.min' => 'El numero de dias solicitados debe ser mayor a cero.',
            'numero_dias_solicitados.max' => 'El numero de dias solicitados excede el limite permitido.',
        ]);

        $validated['estado'] = 'Pendiente';

        DB::transaction(function () use ($validated, $workflow) {

            $vacacion = Vacacion::create($validated);

            if ($vacacion->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $vacacion,
                    tipo: 'vacaciones',
                    pais: $vacacion->pais,
                    nombreSolicitante: $vacacion->solicitante,
                    correoSolicitante: $vacacion->correo_solicitante
                );
            }

        }, 3);

        return redirect()
            ->route('vacaciones.create')
            ->with('status', 'Solicitud de vacaciones guardada correctamente.');
    }
}
