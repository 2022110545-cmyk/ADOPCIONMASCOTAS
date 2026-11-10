<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Enloquent\Factories\HasFactory;



class SolicitudAdopcion extends Model
{
    use Hasfactory;
    protected $table='Solicitud_adopcion';

    protected $fillable=[
        'user_id',
        'mascota_id',
        'fecha',
        'motivo',
        'estado',
        'observacion',
    ];
}
