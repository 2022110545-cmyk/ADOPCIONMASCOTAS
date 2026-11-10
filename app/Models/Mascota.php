<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use hasfactory;

    protected $fillable=[
        'refugio_id',
        'nombre',
        'especio',
        'raza',
        'edad_meses',
        'sexo',
        'caracter',
        'requisitos_adopcion',
        'estado',
    ];
}
