<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Services\SolicitudWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function create(): View
    {
        return view('asistencias.create', [
            'tipos' => Asistencia::TIPOS,
            'paises' => Asistencia::PAISES,
        ]);
    }

    public function store(
        Request $request,
        SolicitudWorkflowService $workflow
    ): RedirectResponse {

        $datos = $request->validate([
            'pais' => [
                'required',
                Rule::in(Asistencia::PAISES),
            ],

            'cedula' => [
                'required',
                'string',
                'max:20',
                'regex:/^[a-zA-Z0-9\-]+$/',
            ],

            'nombre' => [
                'required',
                'string',
                'max:150',
            ],

            'correo_solicitante' => [
                'required',
                'email',
                'max:255',
            ],

            'tipo_asistencia' => [
                'required',
                Rule::in(array_keys(Asistencia::TIPOS)),
            ],
        ]);

        $zonasHorarias = [
            'Ecuador' => 'America/Guayaquil',
            'Peru' => 'America/Lima',
            'Colombia' => 'America/Bogota',
        ];

        $ahora = now($zonasHorarias[$datos['pais']]);

        DB::transaction(function () use (
            $datos,
            $ahora,
            $workflow
        ) {

            $asistencia = Asistencia::create([
                'user_id' => Auth::id(),
                'pais' => $datos['pais'],
                'cedula' => trim($datos['cedula']),
                'nombre' => trim($datos['nombre']),
                'correo_solicitante' => strtolower(
                    trim($datos['correo_solicitante'])
                ),
                'tipo_asistencia' => $datos['tipo_asistencia'],
                'fecha' => $ahora->toDateString(),
                'hora' => $ahora->format('H:i:s'),
            ]);

            if ($asistencia->pais === 'Colombia') {

                $workflow->registrar(
                    solicitable: $asistencia,
                    tipo: 'asistencias',
                    pais: $asistencia->pais,
                    nombreSolicitante: $asistencia->nombre,
                    correoSolicitante: $asistencia->correo_solicitante
                );
            }

        }, 3);

        return redirect()
            ->route('asistencias.create')
            ->with(
                'success',
                'La asistencia se ha registrado correctamente.'
            );
    }
}