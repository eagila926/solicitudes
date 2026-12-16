<?php

namespace App\Http\Controllers;

use App\Models\Anticipo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SolicitudWorkflowService;
use Illuminate\Support\Facades\DB;

class AnticipoController extends Controller
{
    public const TIPOS_SOLICITUD = [
        'Anticipo Sueldo',
        'Anticipo Decimos',
        'Anticipo Beneficios Sociales(Bonos)',
    ];

    public const TIPOS_CUENTA = [
        'Ahorros',
        'Corriente',
    ];

    public const PAISES = [
        'Ecuador',
        'Peru',
        'Colombia',
    ];

    public function create(): View
    {
        return view('anticipos.create', [
            'tiposSolicitud' => self::TIPOS_SOLICITUD,
            'tiposCuenta' => self::TIPOS_CUENTA,
            'paises' => self::PAISES,
        ]);
    }

    public function store(
        Request $request,
        SolicitudWorkflowService $workflow
    ): RedirectResponse
    {
        $validated = $request->validate([
            'cedula' => ['required', 'string', 'max:20'],
            'solicitante' => ['required', 'string', 'max:255'],
            'correo_solicitante' => ['required', 'email', 'max:255'],
            'tipo_solicitud' => ['required', 'in:'.implode(',', self::TIPOS_SOLICITUD)],
            'monto_solicitado' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'motivo_solicitud' => ['required', 'string', 'max:2000'],
            'banco' => ['required', 'string', 'max:255'],
            'numero_cuenta' => ['required', 'string', 'max:40'],
            'tipo_cuenta' => ['required', 'in:'.implode(',', self::TIPOS_CUENTA)],
            'pais' => ['required', 'in:'.implode(',', self::PAISES)],
        ], [
            'monto_solicitado.min' => 'El monto solicitado debe ser mayor a cero.',
            'monto_solicitado.max' => 'El monto solicitado excede el limite permitido.',
        ]);

        $validated['estado'] = 'Pendiente';

        DB::transaction(function () use ($validated, $workflow) {

            $anticipo = Anticipo::create($validated);

            if ($anticipo->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $anticipo,
                    tipo: 'anticipos',
                    pais: $anticipo->pais,
                    nombreSolicitante: $anticipo->solicitante,
                    correoSolicitante: $anticipo->correo_solicitante
                );
            }

        }, 3);

        return redirect()
            ->route('anticipos.create')
            ->with('status', 'Solicitud de anticipo guardada correctamente.');
    }
}
