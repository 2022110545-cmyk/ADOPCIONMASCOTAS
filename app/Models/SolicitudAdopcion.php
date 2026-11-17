<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudAdopcion extends Model
{
    use HasFactory;

    protected $table = 'solicitud_adopciones';

    protected $fillable = [
        'user_id',
        'mascota_id',
        'fecha',
        'motivo',
        'estado',
        'observaciones',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }

    public function visitas()
{
    return $this->hasMany(Visita::class, 'solicitud_id');
}
}