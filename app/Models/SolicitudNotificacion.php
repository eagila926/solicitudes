<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudNotificacion extends Model
{
    protected $table = 'solicitud_notificaciones';

    protected $fillable = [
        'aprobacion_id',
        'destinatario',
        'evento',
        'asunto',
        'estado',
        'intentos',
        'error',
        'enviado_at',
        'proximo_intento_at',
    ];

    protected $casts = [
        'intentos' => 'integer',
        'enviado_at' => 'datetime',
        'proximo_intento_at' => 'datetime',
    ];

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_PROCESANDO = 'procesando';
    public const ESTADO_ENVIADO = 'enviado';
    public const ESTADO_FALLIDO = 'fallido';

    public const EVENTO_REGISTRO = 'registro';
    public const EVENTO_APROBACION = 'aprobacion';
    public const EVENTO_RECHAZO = 'rechazo';

    public const MAX_INTENTOS = 5;

    public function aprobacion(): BelongsTo
    {
        return $this->belongsTo(
            SolicitudAprobacion::class,
            'aprobacion_id'
        );
    }

    public function estaEnviada(): bool
    {
        return $this->estado === self::ESTADO_ENVIADO;
    }

    public function puedeReintentarse(): bool
    {
        return in_array($this->estado, [
            self::ESTADO_PENDIENTE,
            self::ESTADO_FALLIDO,
        ], true)
            && $this->intentos < self::MAX_INTENTOS
            && (
                $this->proximo_intento_at === null ||
                $this->proximo_intento_at->lte(now())
            );
    }

    public function setDestinatarioAttribute(string $value): void
    {
        $this->attributes['destinatario'] = strtolower(trim($value));
    }
}