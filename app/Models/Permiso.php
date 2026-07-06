<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $fillable = [
        'pais',
        'solicitante',
        'correo',
        'supervisor',
        'fecha_permiso',
        'hora_inicio_permiso',
        'hora_fin_permiso',
        'motivo_permiso',
        'forma_recuperar',
        'detalle_recuperacion_tiempo',
        'estado',
    ];
}
