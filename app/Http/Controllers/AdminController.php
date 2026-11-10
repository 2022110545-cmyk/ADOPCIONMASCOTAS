<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function Solicitudes(){
        $todasSolicitudes=[
            [
            'id'=>Sol-001,
            'adoptante'=>'Carlo Montes',
            'mascota'=> 'Max',
            'estado'=> 'Pendiente'
            ],
        ];

        return view('admin.solicitudes',compact('TodasSolicitudes'));
    }

    public function coordinarVisita(){
        return view('admin.coordinar-visita');
    }
}
