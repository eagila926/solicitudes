<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teletrabajo extends Model
{
    protected $fillable = [
        'pais',
        'nombre_solicitante',
        'cedula',
        'correo_solicitante',
        'supervisor',
        'fecha_inicio',
        'fecha_finalizacion',
        'motivo',
        'estado',
    ];
}
