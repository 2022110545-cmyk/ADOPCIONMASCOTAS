<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

     public function editarMascota(\App\Models\Mascota $mascota)
    {
        $refugio = auth()->user()->refugio;
        abort_if(!$refugio || $mascota->refugio_id !== $refugio->id, 403, 'Esta mascota no pertenece a tu refugio.');

        return view('refugio.editar', compact('mascota'));
    }

    public function actualizarMascota(Request $request, \App\Models\Mascota $mascota)
    {
        $refugio = auth()->user()->refugio;
        abort_if(!$refugio || $mascota->refugio_id !== $refugio->id, 403, 'Esta mascota no pertenece a tu refugio.');

        $datos = $request->validate([
            'nombre'              => ['required', 'string', 'max:100'],
            'especie'             => ['required', 'string', 'max:50'],
            'raza'                => ['required', 'string', 'max:100'],
            'edad_meses'          => ['required', 'integer', 'min:0', 'max:300'],
            'sexo'                => ['required', 'string', 'max:20'],
            'caracter'            => ['nullable', 'string', 'max:255'],
            'requisitos_adopcion' => ['nullable', 'string', 'max:500'],
            'foto'                => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($mascota->foto) {
                Storage::disk('public')->delete($mascota->foto);
            }
            $datos['foto'] = $request->file('foto')->store('mascotas', 'public');
        } else {
            unset($datos['foto']);
        }

        $mascota->update($datos);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Datos de "' . $mascota->nombre . '" actualizados correctamente.');
    }
}