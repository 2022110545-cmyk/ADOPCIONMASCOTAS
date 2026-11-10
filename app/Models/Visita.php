<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visita extends Model
{
    use hasfactory;

    protected $fillable=[
        'solicitud_id',
        'Fecha_hora',
        'Tipo',
        'Estado',
        'Resultado',
    ];
}
