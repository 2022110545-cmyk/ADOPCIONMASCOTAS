<?php

namespace App\Http\Controllers;

use App\Models\SolicitudAdopcion;
use App\Models\Visita;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota'])->get();
        return view('admin.solicitudes', compact('solicitudes'));
    }

    public function cambiarEstado(Request $request, SolicitudAdopcion $solicitud)
    {
        $solicitud->update(['estado' => $request->estado]);
        return back();
    }

    public function coordinarVisita()
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota'])->get();
        return view('admin.coordinar', compact('solicitudes'));
    }

    public function guardarVisita(Request $request)
    {
        Visita::create($request->only('solicitud_id', 'tipo', 'fecha_hora'));
        return redirect()->route('admin.solicitudes');
    }
}