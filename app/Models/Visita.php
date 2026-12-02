<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visita extends Model
{
    protected $fillable = [
        'solicitud_id',
        'fecha_hora',
        'tipo',
        'estado',
        'resultado',
    ];

    /** Solicitud de adopción a la que pertenece la visita. */
    public function solicitud()
    {
        return $this->belongsTo(SolicitudAdopcion::class, 'solicitud_id');
    }
}