<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    protected $fillable = [
        'pais',
        'nombre_completo',
        'cedula',
        'correo_electronico',
        'monto_solicitado',
        'motivo_prestamo',
        'plazo_diferir',
        'banco',
        'tipo_cuenta',
        'numero_cuenta',
        'estado',
    ];
}
