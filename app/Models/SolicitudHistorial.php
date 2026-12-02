<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudHistorial extends Model
{
    protected $table = 'solicitud_historiales';

    protected $fillable = [
        'aprobacion_id',
        'user_id',
        'usuario_email',
        'accion',
        'estado_anterior',
        'estado_nuevo',
        'observacion',
    ];

    public const ACCION_REGISTRO = 'registro';
    public const ACCION_APROBACION = 'aprobacion';
    public const ACCION_RECHAZO = 'rechazo';

    public function aprobacion(): BelongsTo
    {
        return $this->belongsTo(
            SolicitudAprobacion::class,
            'aprobacion_id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}