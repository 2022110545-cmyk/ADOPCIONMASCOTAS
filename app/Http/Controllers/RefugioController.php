<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RefugioController extends Controller
{
    public function mascotas(){
        $mismascotas=[
            [
            'id'=>1,
            'nombre'=>'Max',
            'especie'=> 'Perro',
            'estado'=> 'Disponible'
            ],
        ];

        return view('refugio.mascotas',compact('misMascotas'));
    }

    public function crearMascota(){
        return view('refugio.crear-mascota');
    }
}
