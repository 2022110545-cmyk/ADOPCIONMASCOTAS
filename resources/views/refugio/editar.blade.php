<x-layouts::app :title="__('Editar mascota')">
    <div class="mx-auto w-full max-w-xl space-y-6 p-4">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Editar {{ $mascota->nombre }}</h1>
            <a href="{{ route('refugio.mascotas') }}"
               class="rounded-lg border border-zinc-300 px-4 py-2 text-sm">
                Cancelar
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- enctype es obligatorio para poder subir la foto --}}
        <form method="POST" action="{{ route('refugio.actualizar', $mascota) }}"
              enctype="multipart/form-data"
              class="space-y-4 rounded-xl border border-zinc-200 p-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre) }}" required
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm">Especie</label>
                <input type="text" name="especie" value="{{ old('especie', $mascota->especie) }}" required
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm">Raza</label>
                <input type="text" name="raza" value="{{ old('raza', $mascota->raza) }}" required
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm">Edad (meses)</label>
                <input type="number" name="edad_meses" min="0" value="{{ old('edad_meses', $mascota->edad_meses) }}" required
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm">Sexo</label>
                <select name="sexo" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
                    <option value="Macho" @selected(old('sexo', $mascota->sexo) === 'Macho')>Macho</option>
                    <option value="Hembra" @selected(old('sexo', $mascota->sexo) === 'Hembra')>Hembra</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm">Carácter</label>
                <input type="text" name="caracter" value="{{ old('caracter', $mascota->caracter) }}"
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm">Requisitos de adopción</label>
                <input type="text" name="requisitos_adopcion" value="{{ old('requisitos_adopcion', $mascota->requisitos_adopcion) }}"
                       class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm">
            </div>

            {{-- Foto --}}
            <div>
                <label class="mb-1 block text-sm">Foto</label>

                @if($mascota->foto)
                    <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}"
                         style="width:200px;aspect-ratio:4/3;object-fit:cover;border-radius:0.5rem;margin-bottom:0.5rem;">
                    <p class="mb-2 text-xs text-zinc-500">Foto actual. Sube otra solo si quieres cambiarla.</p>
                @else
                    <p class="mb-2 text-xs text-zinc-500">Esta mascota todavía no tiene foto.</p>
                @endif

                <input type="file" name="foto" accept="image/*" class="block w-full text-sm">
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                Guardar cambios
            </button>
        </form>
    </div>
</x-layouts::app>