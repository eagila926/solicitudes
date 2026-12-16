<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoraExtra extends Model
{
    protected $table = 'horas_extras';

    protected $fillable = [
        'pais',
        'cedula',
        'solicitante',
        'correo_solicitante',
        'supervisor',
        'fecha_trabajo',
        'hora_inicio',
        'hora_fin',
        'total_minutos',
        'total_horas',
        'motivo',
        'estado',
    ];

    protected $casts = [
        'fecha_trabajo' => 'date',
        'total_minutos' => 'integer',
        'total_horas' => 'decimal:2',
    ];

    public function getDuracionAttribute(): string
    {
        $horas = intdiv($this->total_minutos, 60);
        $minutos = $this->total_minutos % 60;

        return "{$horas} h {$minutos} min";
    }
}