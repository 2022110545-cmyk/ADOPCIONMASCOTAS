<x-layouts::app :title="__('Registrar mascota')">
    <div class="mx-auto w-full max-w-xl space-y-6 p-4">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Registrar mascota</h1>

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('refugio.guardar') }}" enctype="multipart/form-data"
              class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Especie</label>
                <select name="especie" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
                    <option value="Perro" @selected(old('especie') == 'Perro')>Perro</option>
                    <option value="Gato" @selected(old('especie') == 'Gato')>Gato</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Raza</label>
                <input type="text" name="raza" value="{{ old('raza') }}" required
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Edad (meses)</label>
                <input type="number" name="edad_meses" value="{{ old('edad_meses') }}" min="0" required
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Sexo</label>
                <select name="sexo" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
                    <option value="Macho" @selected(old('sexo') == 'Macho')>Macho</option>
                    <option value="Hembra" @selected(old('sexo') == 'Hembra')>Hembra</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Carácter</label>
                <input type="text" name="caracter" value="{{ old('caracter') }}" required
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Requisitos de adopción</label>
                <input type="text" name="requisitos_adopcion" value="{{ old('requisitos_adopcion') }}" required
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Foto</label>
                <input type="file" name="foto" accept="image/*" required>
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Guardar
            </button>
        </form>
    </div>
</x-layouts::app>