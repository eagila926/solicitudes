<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\SolicitudWorkflowService;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    public const PAISES = [
        'Ecuador',
        'Peru',
        'Colombia',
    ];

    public const TIPOS_CUENTA = [
        'Ahorros',
        'Corriente',
    ];

    public function create(): View
    {
        return view('prestamos.create', [
            'paises' => self::PAISES,
            'tiposCuenta' => self::TIPOS_CUENTA,
        ]);
    }

    public function store(
        Request $request,
        SolicitudWorkflowService $workflow
    ): RedirectResponse
    {
        $validated = $request->validate([
            'pais' => ['required', 'in:'.implode(',', self::PAISES)],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'max:20'],
            'correo_electronico' => ['required', 'email', 'max:255'],
            'monto_solicitado' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'motivo_prestamo' => ['required', 'string', 'max:2000'],
            'plazo_diferir' => ['required', 'string', 'max:100'],
            'banco' => ['required', 'string', 'max:255'],
            'tipo_cuenta' => ['required', 'in:'.implode(',', self::TIPOS_CUENTA)],
            'numero_cuenta' => ['required', 'string', 'max:40'],
        ], [
            'monto_solicitado.min' => 'El monto solicitado debe ser mayor a cero.',
            'monto_solicitado.max' => 'El monto solicitado excede el limite permitido.',
        ]);

        $validated['estado'] = 'Pendiente';

        DB::transaction(function () use ($validated, $workflow) {

            $prestamo = Prestamo::create($validated);

            if ($prestamo->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $prestamo,
                    tipo: 'prestamos',
                    pais: $prestamo->pais,
                    nombreSolicitante: $prestamo->nombre_completo,
                    correoSolicitante: $prestamo->correo_electronico
                );
            }

        }, 3);

        return redirect()
            ->route('prestamos.create')
            ->with('status', 'Solicitud de prestamo guardada correctamente.');
    }
}
