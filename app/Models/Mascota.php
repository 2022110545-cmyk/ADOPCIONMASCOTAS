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

    public function solicitudes()
    {
        return $this->hasMany(SolicitudAdopcion::class);
    }
}