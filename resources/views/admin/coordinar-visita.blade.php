<x-layouts::app :title="__('Coordinar visita')">
    <div class="mx-auto w-full max-w-xl space-y-6 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Coordinar visita</h1>
            <a href="{{ route('admin.solicitudes') }}" class="text-sm font-semibold text-indigo-600">← Solicitudes</a>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.visita.guardar') }}" class="space-y-4">
            @csrf

            <select name="solicitud_id" required
                    class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                @foreach($solicitudes as $s)
                    <option value="{{ $s->id }}" @selected($seleccionada == $s->id)>
                        #{{ $s->id }} · {{ $s->user->name }} · {{ $s->mascota->nombre }}
                    </option>
                @endforeach
            </select>

            <select name="tipo" required
                    class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                <option value="Visita">Visita</option>
                <option value="Entrevista">Entrevista</option>
            </select>

            <input type="datetime-local" name="fecha_hora" required
                   class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

            <button class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Programar
            </button>
        </form>
    </div>
</x-layouts::app>