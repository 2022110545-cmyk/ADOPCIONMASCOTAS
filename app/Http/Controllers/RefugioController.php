<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\SolicitudAdopcion;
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
        $mascotas = Mascota::where('refugio_id', $this->refugioActual()->id)->get();

        return view('refugio.mascotas', compact('mascotas'));
    }

    public function crearMascota()
    {
        return view('refugio.registrar');
    }

    public function guardarMascota(Request $request)
    {
        $datos = $request->validate([
            'nombre'              => ['required', 'string', 'max:100'],
            'especie'             => ['required', 'string', 'max:50'],
            'raza'                => ['required', 'string', 'max:100'],
            'edad_meses'          => ['required', 'integer', 'min:0', 'max:300'],
            'sexo'                => ['required', 'string', 'max:20'],
            'caracter'            => ['nullable', 'string', 'max:255'],
            'requisitos_adopcion' => ['nullable', 'string', 'max:500'],
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'especie.required'    => 'La especie es obligatoria.',
            'raza.required'       => 'La raza es obligatoria.',
            'edad_meses.required' => 'La edad en meses es obligatoria.',
            'edad_meses.integer'  => 'La edad debe ser un número entero.',
            'sexo.required'       => 'El sexo es obligatorio.',
        ]);

        $datos['refugio_id'] = $this->refugioActual()->id;
        $datos['estado']     = 'Disponible';

        Mascota::create($datos);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota "' . $datos['nombre'] . '" registrada correctamente.');
    }

    public function solicitudes()
    {
        $refugio = $this->refugioActual();

        $solicitudes = SolicitudAdopcion::with(['user', 'mascota'])
            ->whereHas('mascota', fn ($q) => $q->where('refugio_id', $refugio->id))
            ->latest()
            ->get();

        return view('refugio.solicitudes', compact('solicitudes'));
    }

    public function cambiarEstado(Request $request, SolicitudAdopcion $solicitud)
    {
        $refugio = $this->refugioActual();

        // Un refugio no puede decidir sobre mascotas de otro refugio
        abort_if($solicitud->mascota->refugio_id !== $refugio->id, 403, 'Esta solicitud no pertenece a tu refugio.');

        $data = $request->validate([
            'estado' => ['required', 'in:Aprobada,Rechazada'],
        ], [
            'estado.required' => 'Debes indicar el nuevo estado.',
            'estado.in'       => 'El estado debe ser Aprobada o Rechazada.',
        ]);

        $solicitud->update(['estado' => $data['estado']]);

        return back()->with('ok', 'Solicitud #' . $solicitud->id . ' marcada como ' . $data['estado'] . '.');
    }
}