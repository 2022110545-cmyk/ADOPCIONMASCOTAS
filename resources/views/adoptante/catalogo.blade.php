<x-layouts::app :title="__('Catálogo')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4"
         x-data="{ q: '' }">

        {{-- Encabezado --}}
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Catálogo de mascotas</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                {{ count($mascotas) }} mascotas esperan un hogar
            </p>
        </div>

        {{-- Buscador --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <input
                type="text"
                x-model="q"
                placeholder="Buscar por nombre, especie o raza..."
                class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"
            >
        </div>

        {{-- Tarjetas --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($mascotas as $m)
                <div
                    x-show="'{{ strtolower($m['nombre'].' '.$m['especie'].' '.$m['raza']) }}'.includes(q.toLowerCase())"
                    class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900"
                >
                    <div class="flex items-start justify-between">
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $m['nombre'] }}</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                            {{ $m['especie'] === 'Perro'
                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'
                                : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300' }}">
                            {{ $m['especie'] }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                        Raza: <span class="font-medium text-zinc-700 dark:text-zinc-200">{{ $m['raza'] }}</span>
                    </p>

                    <button type="button"
                        class="mt-4 w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Solicitar adopción
                    </button>
                </div>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500 dark:border-zinc-700">
                    Aún no hay mascotas registradas.
                </p>
            @endforelse
        </div>
    </div>
</x-layouts::app>