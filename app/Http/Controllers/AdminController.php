<?php

namespace App\Http\Controllers;

use App\Models\SolicitudAdopcion;
use App\Models\Visita;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota', 'visitas'])->latest()->get();

        return view('admin.solicitudes', compact('solicitudes'));
    }

    public function cambiarEstado(Request $request, SolicitudAdopcion $solicitud)
    {
        $data = $request->validate([
            'estado' => 'required|in:En_Evaluacion,Aprobada,Rechazada',
        ]);

        $solicitud->update(['estado' => $data['estado']]);

        $estadoMascota = [
            'En_Evaluacion' => 'En_Proceso',
            'Aprobada'      => 'Adoptada',
            'Rechazada'     => 'Disponible',
        ];

        $solicitud->mascota->update(['estado' => $estadoMascota[$data['estado']]]);

        return back()->with('ok', 'Solicitud #' . $solicitud->id . ' marcada como ' . $data['estado'] . '.');
    }

    public function coordinarVisita(Request $request)
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota', 'visitas'])->latest()->get();
        $seleccionada = $request->query('solicitud');

        return view('admin.coordinar-visita', compact('solicitudes', 'seleccionada'));
    }

    public function guardarVisita(Request $request)
    {
        $data = $request->validate([
            'solicitud_id' => 'required|exists:solicitud_adopciones,id',
            'tipo'         => 'required|in:Visita,Entrevista',
            'fecha_hora'   => 'required|date',
        ]);

        Visita::create($data);

        return redirect()
            ->route('admin.solicitudes')
            ->with('ok', 'Visita coordinada correctamente.');
    }
}