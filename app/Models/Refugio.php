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

    /** Usuario (rol Refugio) dueño del refugio. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Mascotas registradas por el refugio. */
    public function mascotas()
    {
        return $this->hasMany(Mascota::class);
    }
}