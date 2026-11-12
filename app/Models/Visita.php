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
        'resultado'];
}