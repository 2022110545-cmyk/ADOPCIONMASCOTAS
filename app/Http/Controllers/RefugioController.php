<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;

class RefugioController extends Controller
{
    public function mascotas()
    {
        $mascotas = Mascota::where('refugio_id', auth()->user()->refugio->id)->get();
        return view('refugio.mascotas', compact('mascotas'));
    }

    public function crearMascota()
    {
        return view('refugio.registrar');
    }

    public function guardarMascota(Request $request)
    {
        $datos = $request->only('nombre', 'especie', 'raza', 'edad_meses', 'sexo', 'caracter', 'requisitos_adopcion');
        $datos['refugio_id'] = auth()->user()->refugio->id;

        Mascota::create($datos);

        return redirect()->route('refugio.mascotas');
    }
}