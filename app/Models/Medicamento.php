<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $fillable = [
        'pais',
        'solicitante',
        'correo_solicitante',
        'cajero',
        'medicamentos_solicitar',
        'forma_pago',
        'proposito_mas_tres_unidades',
        'estado',
    ];
}
