<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;

class RefugioController extends Controller
{
    private function refugioActual()
    {
        $refugio = auth()->user()->refugio;

        abort_if(!$refugio, 403, 'Tu usuario no tiene un refugio asociado.');

        return $refugio;
    }

    public function mascotas()
    {
        $mascotas = Mascota::with('solicitudes')
            ->where('refugio_id', $this->refugioActual()->id)
            ->get();

        return view('refugio.mascotas', compact('mascotas'));
    }

    public function crearMascota()
    {
        return view('refugio.registrar');
    }

    public function guardarMascota(Request $request)
    {
        $datos = $request->validate([
            'nombre'              => 'required|string|max:100',
            'especie'             => 'required|in:Perro,Gato',
            'raza'                => 'required|string|max:100',
            'edad_meses'          => 'required|integer|min:0|max:300',
            'sexo'                => 'required|in:Macho,Hembra',
            'caracter'            => 'required|string|max:255',
            'requisitos_adopcion' => 'required|string|max:500',
            'foto'                => 'required|image|max:2048',
        ]);

        $datos['refugio_id'] = $this->refugioActual()->id;
        $datos['estado']     = 'Disponible';
        $datos['foto']       = $request->file('foto')->store('mascotas', 'public');

        Mascota::create($datos);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota "' . $datos['nombre'] . '" registrada correctamente.');
    }
}