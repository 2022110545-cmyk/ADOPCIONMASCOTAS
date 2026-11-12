<?php
namespace App\Http\Controllers;

use App\Models\SolicitudAdopcion;
use App\Models\Visita;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota'])->latest()->get();

        return view('admin.solicitudes', compact('solicitudes'));
    }

    public function cambiarEstado(Request $request, SolicitudAdopcion $solicitud)
    {
        $data = $request->validate([
            'estado' => ['required', 'in:Aprobada,Rechazada'],
        ], [
            'estado.required' => 'Debes indicar el nuevo estado.',
            'estado.in'       => 'El estado debe ser Aprobada o Rechazada.',
        ]);

        $solicitud->update(['estado' => $data['estado']]);

        return back()->with('ok', 'Solicitud #' . $solicitud->id . ' marcada como ' . $data['estado'] . '.');
    }

    public function coordinarVisita()
    {
        $solicitudes = SolicitudAdopcion::with(['user', 'mascota'])->latest()->get();

        return view('admin.coordinar', compact('solicitudes'));
    }

    public function guardarVisita(Request $request)
    {
        $data = $request->validate([
            'solicitud_id' => ['required', 'exists:solicitudes,id'],
            'tipo'         => ['required', 'string', 'max:50'],
            'fecha_hora'   => ['required', 'date'],
        ], [
            'solicitud_id.required' => 'Debes elegir una solicitud.',
            'solicitud_id.exists'   => 'La solicitud elegida no existe.',
            'tipo.required'         => 'Indica el tipo de visita.',
            'fecha_hora.required'   => 'Indica la fecha y hora de la visita.',
            'fecha_hora.date'       => 'La fecha y hora no son válidas.',
        ]);

        Visita::create($data);

        return redirect()
            ->route('admin.solicitudes')
            ->with('ok', 'Visita coordinada correctamente.');
    }
}