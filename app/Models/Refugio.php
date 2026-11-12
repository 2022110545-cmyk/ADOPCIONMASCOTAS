<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refugio extends Model
{
    use HasFactory;
    
    protected $table = 'refugios';

    protected $fillable = [
        'user_id',
        'nombre',
        'direccion',
        'telefono',
        'descripcion',
    ];
}