<x-layouts::app :title="__('Coordinar visita')">
    <div class="mx-auto w-full max-w-xl space-y-6 p-4">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Coordinar visita</h1>

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.visita.guardar') }}"
              class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Solicitud</label>
                <select name="solicitud_id" required class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
                    @foreach($solicitudes as $s)
                        <option value="{{ $s->id }}" @selected(old('solicitud_id') == $s->id)>
                            #{{ $s->id }} - {{ $s->user->name }} / {{ $s->mascota->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Tipo</label>
                <select name="tipo" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
                    <option @selected(old('tipo') === 'Visita')>Visita</option>
                    <option @selected(old('tipo') === 'Entrevista')>Entrevista</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Fecha y hora</label>
                <input type="datetime-local" name="fecha_hora" value="{{ old('fecha_hora') }}" required class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            </div>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Programar
            </button>
        </form>
    </div>
</x-layouts::app>