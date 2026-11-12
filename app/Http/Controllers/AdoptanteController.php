<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\SolicitudAdopcion;
use Illuminate\Http\Request;

class AdoptanteController extends Controller
{
    public function catalogo()
    {
        $mascotas = Mascota::where('estado', 'Disponible')->get();

        return view('adoptante.catalogo', compact('mascotas'));
    }

    public function solicitar(Request $request, Mascota $mascota)
    {
        $data = $request->validate([
            'motivo' => ['required', 'string', 'min:10'],
        ]);

        SolicitudAdopcion::create([
            'user_id'    => auth()->id(),
            'mascota_id' => $mascota->id,
            'fecha'      => now()->toDateString(),
            'motivo'     => $data['motivo'],
        ]);

        return back()->with('ok', 'Solicitud enviada para ' . $mascota->nombre);
    }
}