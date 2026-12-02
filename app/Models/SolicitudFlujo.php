<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SolicitudFlujo extends Model
{
    protected $table = 'solicitud_flujos';

    protected $fillable = [
        'pais',
        'tipo',
        'nombre',
        'requiere_aprobacion',
        'notificar_solicitante',
        'activo',
    ];

    protected $casts = [
        'requiere_aprobacion' => 'boolean',
        'notificar_solicitante' => 'boolean',
        'activo' => 'boolean',
    ];

    public const TIPOS = [
        'medicamentos' => 'Medicamentos',
        'prestamos' => 'Préstamos',
        'anticipos' => 'Anticipos',
        'vacaciones' => 'Vacaciones',
        'permisos' => 'Permisos',
        'teletrabajos' => 'Teletrabajo',
        'asistencias' => 'Registro de asistencia',
        'horasextras' => 'Horas extra',
    ];

    public function destinatarios(): HasMany
    {
        return $this->hasMany(
            SolicitudFlujoDestinatario::class,
            'flujo_id'
        );
    }

    public function aprobadores(): HasMany
    {
        return $this->destinatarios()
            ->where('evento', 'aprobador')
            ->where('activo', true);
    }

    public function aprobaciones(): HasMany
    {
        return $this->hasMany(
            SolicitudAprobacion::class,
            'flujo_id'
        );
    }

    public function correosPorEvento(string $evento): array
    {
        return $this->destinatarios()
            ->where('evento', $evento)
            ->where('activo', true)
            ->pluck('email')
            ->unique()
            ->values()
            ->all();
    }

    public static function buscarActivo(
        string $pais,
        string $tipo
    ): ?self {
        return static::query()
            ->where('pais', $pais)
            ->where('tipo', $tipo)
            ->where('activo', true)
            ->first();
    }
}