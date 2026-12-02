<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'refugio_id',
        'nombre',
        'especie',
        'raza',
        'edad_meses',
        'sexo',
        'caracter',
        'requisitos_adopcion',
        'estado',
        'foto',
    ];

    /** Refugio al que pertenece la mascota. */
    public function refugio()
    {
        return $this->belongsTo(Refugio::class);
    }

    /** Solicitudes de adopción que recibió la mascota. */
    public function solicitudes()
    {
        return $this->hasMany(SolicitudAdopcion::class);
    }
}