<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacacion extends Model
{
    protected $table = 'vacaciones';

    protected $fillable = [
        'pais',
        'solicitante',
        'correo_solicitante',
        'supervisor',
        'fecha_desde',
        'fecha_hasta',
        'numero_dias_solicitados',
        'observaciones',
        'estado',
    ];
}
