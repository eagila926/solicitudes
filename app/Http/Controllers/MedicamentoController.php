<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pais' => ['required', 'in:'.implode(',', self::PAISES)],
            'solicitante' => ['required', 'string', 'max:255'],
            'correo_solicitante' => ['required', 'email', 'max:255'],
            'cajero' => ['required', 'email', 'in:'.implode(',', self::CAJEROS)],
            'medicamentos_solicitar' => ['required', 'string', 'max:2000'],
            'forma_pago' => ['required', 'in:'.implode(',', self::FORMAS_PAGO)],
            'proposito_mas_tres_unidades' => ['required', 'string', 'max:2000'],
        ]);

        $validated['estado'] = 'Pendiente';
        Medicamento::create($validated);

        return redirect()
            ->route('medicamentos.create')
            ->with('status', 'Solicitud de medicamentos guardada correctamente.');
    }
}
