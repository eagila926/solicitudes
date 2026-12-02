<?php

namespace App\Http\Controllers;

use App\Models\SolicitudAprobacion;
use App\Services\SolicitudWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AprobacionController extends Controller
{
    public function show(
        SolicitudAprobacion $solicitud
    ): View {

        Gate::authorize('view', $solicitud);

        $solicitud->load([
            'flujo',
            'solicitable',
            'aprobador',
            'historiales' => fn ($query) =>
                $query->orderBy('created_at')->orderBy('id'),
        ]);

        return view('aprobaciones.show', [
            'solicitud' => $solicitud,
            'original' => $solicitud->solicitable,
        ]);
    }

    public function aprobar(
        Request $request,
        SolicitudAprobacion $solicitud,
        SolicitudWorkflowService $workflow
    ): RedirectResponse {

        Gate::authorize('aprobar', $solicitud);

        $validated = $request->validate([
            'observaciones' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $workflow->aprobar(
            solicitud: $solicitud,
            usuario: $request->user(),
            observaciones: $validated['observaciones'] ?? null
        );

        return redirect()
            ->route('panel')
            ->with(
                'status',
                'La solicitud ha sido aprobada correctamente. '
                .'Las notificaciones serán procesadas automáticamente.'
            );
    }

    public function rechazar(
        Request $request,
        SolicitudAprobacion $solicitud,
        SolicitudWorkflowService $workflow
    ): RedirectResponse {

        Gate::authorize('rechazar', $solicitud);

        $validated = $request->validate([
            'motivo_rechazo' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'motivo_rechazo.required' =>
                'Debes ingresar el motivo del rechazo.',
        ]);

        $workflow->rechazar(
            solicitud: $solicitud,
            usuario: $request->user(),
            motivo: $validated['motivo_rechazo']
        );

        return redirect()
            ->route('panel')
            ->with(
                'status',
                'La solicitud ha sido rechazada correctamente. '
                .'Se notificará al solicitante.'
            );
    }
}
