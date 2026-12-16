<?php

namespace App\Http\Controllers;

use App\Models\Teletrabajo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SolicitudWorkflowService;
use Illuminate\Support\Facades\DB;

class TeletrabajoController extends Controller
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
        return view('teletrabajos.create', [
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
            'nombre_solicitante' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'max:20'],
            'correo_solicitante' => ['required', 'email', 'max:255'],
            'supervisor' => ['required', 'email', function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                if (! in_array($value, self::SUPERVISORES_POR_PAIS[$request->input('pais')] ?? [], true)) {
                    $fail('El supervisor seleccionado no corresponde al pais elegido.');
                }
            }],
            'fecha_inicio' => ['required', 'date'],
            'fecha_finalizacion' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'motivo' => ['required', 'string', 'max:2000'],
        ], [
            'fecha_finalizacion.after_or_equal' => 'La fecha de finalizacion debe ser igual o posterior a la fecha de inicio.',
        ]);

        $validated['estado'] = 'Pendiente';
        Teletrabajo::create($validated);

        return redirect()
            ->route('teletrabajos.create')
            ->with('status', 'Solicitud de teletrabajo guardada correctamente.');
    }
}
