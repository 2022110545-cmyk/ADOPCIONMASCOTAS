<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\SolicitudAdopcion;
use Illuminate\Http\Request;

class AdoptanteController extends Controller
{
    public function catalogo()
    {
        $mascotas = Mascota::where('estado', '!=', 'Retirada')->get();
        $mias = SolicitudAdopcion::where('user_id', auth()->id())
            ->latest()->get()->unique('mascota_id')->keyBy('mascota_id');

        return view('adoptante.catalogo', compact('mascotas', 'mias'));
    }

    public function solicitar(Request $request, Mascota $mascota)
    {
        $data = $request->validate([
            'motivo' => 'required|min:10',
        ], [
            'motivo.required' => 'Debes escribir el motivo de tu solicitud.',
            'motivo.min'      => 'El motivo debe tener al menos 10 caracteres.',
        ]);

        if ($mascota->estado !== 'Disponible') {
            return back()->withErrors([
                'motivo' => $mascota->nombre . ' ya no está disponible para adopción.',
            ]);
        }

        SolicitudAdopcion::create([
            'user_id'    => auth()->id(),
            'mascota_id' => $mascota->id,
            'fecha'      => now()->toDateString(),
            'motivo'     => $data['motivo'],
        ]);

        $mascota->update(['estado' => 'En_Proceso']);

        return redirect()
            ->route('adoptante.catalogo')
            ->with('ok', 'Solicitud enviada para ' . $mascota->nombre);
    }

    public function misSolicitudes()
    {
    $solicitudes = SolicitudAdopcion::with(['mascota', 'visitas'])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('adoptante.solicitudes', compact('solicitudes'));
    }
}