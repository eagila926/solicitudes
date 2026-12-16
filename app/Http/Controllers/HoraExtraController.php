<?php

namespace App\Http\Controllers;

use App\Models\HoraExtra;
use App\Services\SolicitudWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Carbon\Carbon;

class HoraExtraController extends Controller
{
    public const PAISES = [
        'Colombia',
    ];

    public function create(): View
    {
        return view('horasextras.create', [
            'paises' => self::PAISES,
            'supervisores' =>
                TeletrabajoController::SUPERVISORES_POR_PAIS['Colombia'],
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

            'cedula' => [
                'required',
                'string',
                'max:20',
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

            'supervisor' => [
                'required',
                'email',
                Rule::in(
                    TeletrabajoController::SUPERVISORES_POR_PAIS['Colombia']
                ),
            ],

            'fecha_trabajo' => [
                'required',
                'date_format:Y-m-d',
            ],

            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],

            'motivo' => [
                'required',
                'string',
                'max:2000',
            ],

        ], [
            'hora_fin.after' =>
                'La hora de finalización debe ser posterior a la hora de inicio.',
        ]);

        $inicio = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['fecha_trabajo'].' '.$validated['hora_inicio'],
            'America/Bogota'
        );

        $fin = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['fecha_trabajo'].' '.$validated['hora_fin'],
            'America/Bogota'
        );

        $minutos = (int) $inicio->diffInMinutes($fin);

        $validated['total_minutos'] = $minutos;
        $validated['total_horas'] = round($minutos / 60, 2);
        $validated['estado'] = 'Pendiente';

        $validated['correo_solicitante'] = strtolower(
            trim($validated['correo_solicitante'])
        );

        DB::transaction(function () use ($validated, $workflow) {

            $horaExtra = HoraExtra::create($validated);

            $workflow->registrar(
                solicitable: $horaExtra,
                tipo: 'horasextras',
                pais: $horaExtra->pais,
                nombreSolicitante: $horaExtra->solicitante,
                correoSolicitante: $horaExtra->correo_solicitante
            );

        }, 3);

        return redirect()
            ->route('horasextras.create')
            ->with(
                'status',
                'La solicitud de horas extra fue registrada correctamente.'
            );
    }
}