<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anticipo extends Model
{
    protected $fillable = [
        'cedula',
        'solicitante',
        'correo_solicitante',
        'tipo_solicitud',
        'monto_solicitado',
        'motivo_solicitud',
        'banco',
        'numero_cuenta',
        'tipo_cuenta',
        'pais',
        'estado',
    ];
}
