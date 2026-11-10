<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdoptanteController extends Controller
{
    public function catalogo(){
        $mascotas = [
            [
            'id'=>1,
            'nombre'=>'Max',
            'especie'=> 'Perro',
            'raza'=> 'Mestizo'
            ],
            [
            'id'=>2,
            'nombre'=>'Luna',
            'especie'=> 'Gato',
            'raza'=> 'Siames'
            ],
        ];
        return view('adoptante.catalogo',compact('mascotas'));

    }
}
