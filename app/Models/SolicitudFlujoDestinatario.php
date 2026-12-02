<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudFlujoDestinatario extends Model
{
    protected $table = 'solicitud_flujo_destinatarios';

    protected $fillable = [
        'flujo_id',
        'nombre',
        'email',
        'evento',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public const EVENTO_APROBADOR = 'aprobador';
    public const EVENTO_REGISTRO = 'registro';
    public const EVENTO_APROBACION = 'aprobacion';
    public const EVENTO_RECHAZO = 'rechazo';

    public const EVENTOS = [
        self::EVENTO_APROBADOR => 'Aprobador',
        self::EVENTO_REGISTRO => 'Notificación de registro',
        self::EVENTO_APROBACION => 'Notificación de aprobación',
        self::EVENTO_RECHAZO => 'Notificación de rechazo',
    ];

    public function flujo(): BelongsTo
    {
        return $this->belongsTo(
            SolicitudFlujo::class,
            'flujo_id'
        );
    }

    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }
}