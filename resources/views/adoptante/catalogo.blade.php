<x-layouts::app :title="__('Catálogo')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4" x-data="{ q: '' }">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between gap-3">
            <div class="flex flex-col gap-1">
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Catálogo de mascotas</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ count($mascotas) }} mascotas esperan un hogar
                </p>
            </div>

            <a href="{{ route('adoptante.solicitudes') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Mis solicitudes
            </a>
        </div>

        {{-- Mensajes de éxito y de error --}}
        @if (session('ok'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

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
                    x-show="@js(strtolower($m->nombre.' '.$m->especie.' '.$m->raza)).includes(q.toLowerCase())"
                    class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900"
                >
                    <div class="flex items-start justify-between">
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $m->nombre }}</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                            {{ $m->especie === 'Perro'
                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'
                                : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300' }}">
                            {{ $m->especie }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                        Raza: <span class="font-medium text-zinc-700 dark:text-zinc-200">{{ $m->raza }}</span>
                        · Edad: <span class="font-medium text-zinc-700 dark:text-zinc-200">{{ $m->edad_meses }} meses</span>
                        · Sexo: <span class="font-medium text-zinc-700 dark:text-zinc-200">{{ $m->sexo }}</span>
                    </p>

                    {{-- Formulario de solicitud --}}
                    <form method="POST" action="{{ route('adoptante.solicitar', $m) }}" class="mt-4 space-y-2">
                        @csrf
                        <textarea
                            name="motivo"
                            rows="3"
                            required
                            minlength="10"
                            placeholder="¿Por qué quieres adoptar a {{ $m->nombre }}? (mínimo 10 caracteres)"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"
                        ></textarea>
                        <button type="submit"
                            class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                            Solicitar adopción
                        </button>
                    </form>
                </div>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500 dark:border-zinc-700">
                    Aún no hay mascotas disponibles.
                </p>
            @endforelse
        </div>
    </div>
</x-layouts::app>