<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RefugioController extends Controller
{
    /** Devuelve el refugio del usuario logueado o responde 403 si no tiene uno. */
    private function refugioActual()
    {
        $refugio = auth()->user()->refugio;

        abort_if(!$refugio, 403, 'Tu usuario no tiene un refugio asociado.');

        return $refugio;
    }

    /** Responde 403 si la mascota no pertenece al refugio logueado. */
    private function mascotaDelRefugio(Mascota $mascota): void
    {
        abort_if(
            $mascota->refugio_id !== $this->refugioActual()->id,
            403,
            'Esta mascota no pertenece a tu refugio.'
        );
    }

    /** Reglas de validación compartidas por registrar y editar. */
    private function reglas(bool $fotoObligatoria): array
    {
        return [
            'nombre'              => ['required', 'string', 'max:100'],
            'especie'             => ['required', 'in:Perro,Gato'],
            'raza'                => ['required', 'string', 'max:100'],
            'edad_meses'          => ['required', 'integer', 'min:0', 'max:300'],
            'sexo'                => ['required', 'in:Macho,Hembra'],
            'caracter'            => ['required', 'string', 'max:255'],
            'requisitos_adopcion' => ['required', 'string', 'max:500'],
            'foto'                => [
                $fotoObligatoria ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    /** Lista las mascotas del refugio logueado. */
    public function mascotas()
    {
        $mascotas = Mascota::with('solicitudes')
            ->where('refugio_id', $this->refugioActual()->id)
            ->get();

        return view('refugio.mascotas', compact('mascotas'));
    }

    /** Muestra el formulario para registrar una mascota. */
    public function crearMascota()
    {
        return view('refugio.registrar');
    }

    /** Valida y guarda una mascota nueva con su foto. */
    public function guardarMascota(Request $request)
    {
        $datos = $request->validate($this->reglas(true));

        $datos['refugio_id'] = $this->refugioActual()->id;
        $datos['estado']     = 'Disponible';
        $datos['foto']       = $request->file('foto')->store('mascotas', 'public');

        Mascota::create($datos);

        return redirect()
            ->route('refugio.mascotas')
            ->with('ok', 'Mascota "' . $datos['nombre'] . '" registrada correctamente.');
    }

    /** Muestra el formulario de edición (solo si la mascota es del refugio). */
    public function editarMascota(Mascota $mascota)
    {
        $this->mascotaDelRefugio($mascota);

        return view('refugio.editar', compact('mascota'));
    }

    /** Valida y actualiza la mascota; reemplaza la foto solo si se sube una nueva. */
    public function actualizarMascota(Request $request, Mascota $mascota)
    {
        $this->mascotaDelRefugio($mascota);

        $datos = $request->validate($this->reglas(false));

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