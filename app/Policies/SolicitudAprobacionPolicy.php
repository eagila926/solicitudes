<?php

namespace App\Policies;

use App\Models\SolicitudAprobacion;
use App\Models\SolicitudFlujo;
use App\Models\User;

class SolicitudAprobacionPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return SolicitudFlujo::query()
            ->where('pais', 'Colombia')
            ->where('activo', true)
            ->whereHas('destinatarios', function ($query) use ($user) {

                $query->where(
                    'email',
                    strtolower(trim($user->email))
                )
                ->where('activo', true)
                ->whereIn('evento', [
                    'aprobador',
                    'registro',
                ]);

            })
            ->exists();
    }

    public function view(
        User $user,
        SolicitudAprobacion $solicitud
    ): bool {

        if ($solicitud->pais !== 'Colombia') {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        return $solicitud->flujo()
            ->where('pais', $solicitud->pais)
            ->where('tipo', $solicitud->tipo)
            ->where('activo', true)
            ->whereHas('destinatarios', function ($query) use ($user) {

                $query->where(
                    'email',
                    strtolower(trim($user->email))
                )
                ->where('activo', true)
                ->whereIn('evento', [
                    'aprobador',
                    'registro',
                ]);

            })
            ->exists();
    }

    public function aprobar(
        User $user,
        SolicitudAprobacion $solicitud
    ): bool {
        return $solicitud->pais === 'Colombia'
            && $solicitud->puedeResolver($user);
    }

    public function rechazar(
        User $user,
        SolicitudAprobacion $solicitud
    ): bool {
        return $solicitud->pais === 'Colombia'
            && $solicitud->puedeResolver($user);
    }

    public function configurar(User $user): bool
    {
        return $user->hasRole('Admin');
    }
}