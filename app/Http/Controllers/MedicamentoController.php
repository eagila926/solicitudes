<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use App\Services\SolicitudWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicamentoController extends Controller
{
    public const PAISES = [
        'Ecuador',
        'Peru',
        'Colombia',
    ];

    public const CAJEROS = [
        'maria.pluas@escollanos.com.ec',
        'diana.troya@escollanos.com.ec',
        'pamela.gilces@escollanos.com.ec',
        'jimmy.ramos@escollanos.com.ec',
        'kevin.orlando@escollanos.com.ec',
    ];

    public const FORMAS_PAGO = [
        'Descuento a Rol',
        'Pago en caja',
    ];

    public function create(): View
    {
        return view('medicamentos.create', [
            'paises' => self::PAISES,
            'cajeros' => self::CAJEROS,
            'formasPago' => self::FORMAS_PAGO,
        ]);
    }

    public function store(
        Request $request,
        SolicitudWorkflowService $workflow
    ): RedirectResponse {

        $validated = $request->validate([

            'pais' => [
                'required',
                Rule::in(self::PAISES),
            ],

            'solicitante' => [
                'required',
                'string',
                'max:255',
            ],

            'correo_solicitante' => [
                'required',
                'email',
                'max:255',
            ],

            'cajero' => [
                'exclude_if:pais,Colombia',
                'required',
                'email',
                Rule::in(self::CAJEROS),
            ],

            'medicamentos_solicitar' => [
                'required',
                'string',
                'max:2000',
            ],

            'forma_pago' => [
                'required',
                Rule::in(self::FORMAS_PAGO),
            ],

            'proposito_mas_tres_unidades' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $validated['estado'] = 'Pendiente';

        $validated['correo_solicitante'] = strtolower(
            trim($validated['correo_solicitante'])
        );

        /*
        |--------------------------------------------------------------------------
        | Colombia no requiere seleccionar un cajero de Ecuador
        |--------------------------------------------------------------------------
        */

        if ($validated['pais'] === 'Colombia') {
            $validated['cajero'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Registrar solicitud y flujo de aprobación
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $validated,
            $workflow
        ) {

            $medicamento = Medicamento::create($validated);

            if ($medicamento->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $medicamento,
                    tipo: 'medicamentos',
                    pais: $medicamento->pais,
                    nombreSolicitante: $medicamento->solicitante,
                    correoSolicitante: $medicamento->correo_solicitante
                );
            }

        }, 3);

        return redirect()
            ->route('medicamentos.create')
            ->with(
                'status',
                'Solicitud de medicamentos guardada correctamente.'
            );
    }
}
