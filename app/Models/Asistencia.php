<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'user_id',
        'pais',
        'cedula',
        'nombre',
        'correo_solicitante',
        'tipo_asistencia',
        'fecha',
        'hora',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public const PAISES = [
        'Ecuador',
        'Peru',
        'Colombia',
    ];

    public const TIPOS = [
        'teletrabajo' => 'Teletrabajo',
        'motorizados' => 'Motorizados',
        'fuera_oficina' => 'Trabajo fuera de oficina',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTipoNombreAttribute(): string
    {
        return self::TIPOS[$this->tipo_asistencia]
            ?? $this->tipo_asistencia;
    }
}