<?php
namespace App\Models;

use Illuminate\Database\Enloquent\Factories\HasFactory;
use Illuminate\Database\Enloquent\Model;

class Refugio extends Model
{
    use hasfactory;

    protected $fillable=[
        'user_id',
        'nombre',
        'direccion',
        'telefono',
        'descripcion',
    ];
}

