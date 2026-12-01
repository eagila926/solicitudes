<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AsistenciaController extends Controller
{
    public function create()
    {
        $tipos = Asistencia::TIPOS;

        return view('asistencias.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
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
            'tipo_asistencia' => [
                'required',
                Rule::in(array_keys(Asistencia::TIPOS)),
            ],
        ]);

        $ahora = now('America/Guayaquil');

        Asistencia::create([
            'user_id' => Auth::id(),
            'cedula' => trim($datos['cedula']),
            'nombre' => trim($datos['nombre']),
            'tipo_asistencia' => $datos['tipo_asistencia'],
            'fecha' => $ahora->toDateString(),
            'hora' => $ahora->format('H:i:s'),
        ]);

        return redirect()
            ->route('asistencias.create')
            ->with(
                'success',
                'La asistencia se ha registrado correctamente.'
            );
    }
}