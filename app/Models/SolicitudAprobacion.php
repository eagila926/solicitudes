<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class SolicitudAprobacion extends Model
{
    protected $table = 'solicitud_aprobaciones';

    protected $fillable = [
        'uuid',
        'flujo_id',
        'solicitable_type',
        'solicitable_id',
        'pais',
        'tipo',
        'nombre_solicitante',
        'correo_solicitante',
        'estado',
        'aprobador_id',
        'aprobador_email',
        'fecha_resolucion',
        'motivo_rechazo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_resolucion' => 'datetime',
    ];

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_APROBADA = 'aprobada';
    public const ESTADO_RECHAZADA = 'rechazada';
    public const ESTADO_REGISTRADA = 'registrada';

    public const ESTADOS = [
        self::ESTADO_PENDIENTE => 'Pendiente',
        self::ESTADO_APROBADA => 'Aprobada',
        self::ESTADO_RECHAZADA => 'Rechazada',
        self::ESTADO_REGISTRADA => 'Registrada',
    ];

    protected static function booted(): void
    {
        static::creating(function (SolicitudAprobacion $solicitud) {
            if (empty($solicitud->uuid)) {
                $solicitud->uuid = (string) Str::uuid();
            }
        });
    }

    public function flujo(): BelongsTo
    {
        return $this->belongsTo(
            SolicitudFlujo::class,
            'flujo_id'
        );
    }

    public function solicitable(): MorphTo
    {
        return $this->morphTo();
    }

    public function aprobador(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'aprobador_id'
        );
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(
            SolicitudHistorial::class,
            'aprobacion_id'
        );
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(
            SolicitudNotificacion::class,
            'aprobacion_id'
        );
    }

    public function estaPendiente(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    public function estaAprobada(): bool
    {
        return $this->estado === self::ESTADO_APROBADA;
    }

    public function estaRechazada(): bool
    {
        return $this->estado === self::ESTADO_RECHAZADA;
    }

    public function estaRegistrada(): bool
    {
        return $this->estado === self::ESTADO_REGISTRADA;
    }

    public function puedeResolver(User $user): bool
    {
        if (! $this->estaPendiente()) {
            return false;
        }

        if (
            ! $this->flujo ||
            ! $this->flujo->activo ||
            ! $this->flujo->requiere_aprobacion ||
            $this->flujo->pais !== $this->pais ||
            $this->flujo->tipo !== $this->tipo
        ) {
            return false;
        }

        return $this->flujo
            ->aprobadores()
            ->where('email', strtolower(trim($user->email)))
            ->exists();
    }

    public function getEstadoNombreAttribute(): string
    {
        return self::ESTADOS[$this->estado]
            ?? ucfirst($this->estado);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}