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
        ], [
            'motivo.required' => 'Debes escribir el motivo de tu solicitud.',
            'motivo.min'      => 'El motivo debe tener al menos 10 caracteres.',
        ]);

        if ($mascota->estado !== 'Disponible') {
            return back()->withErrors([
                'motivo' => $mascota->nombre . ' ya no está disponible para adopción.',
            ]);
        }

        $yaExiste = SolicitudAdopcion::where('user_id', auth()->id())
            ->where('mascota_id', $mascota->id)
            ->exists();

        if ($yaExiste) {
            return back()->withErrors([
                'motivo' => 'Ya enviaste una solicitud para ' . $mascota->nombre . '.',
            ]);
        }

        SolicitudAdopcion::create([
            'user_id'    => auth()->id(),
            'mascota_id' => $mascota->id,
            'fecha'      => now()->toDateString(),
            'motivo'     => $data['motivo'],
        ]);

        return redirect()
            ->route('adoptante.solicitudes')
            ->with('ok', 'Solicitud enviada para ' . $mascota->nombre);
    }

    public function misSolicitudes()
    {
        $solicitudes = SolicitudAdopcion::with('mascota')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('adoptante.solicitudes', compact('solicitudes'));
    }
}