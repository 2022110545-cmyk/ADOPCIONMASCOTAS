<x-layouts::app :title="__('Catálogo')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Catálogo de mascotas</h1>
                <p class="text-sm text-zinc-500">{{ count($mascotas) }} mascotas</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('adoptante.solicitudes') }}" class="text-sm font-semibold text-indigo-600">Mis solicitudes</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-zinc-800 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700">
                        Salir
                    </button>
                </form>
            </div>
        </div>

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="GET" class="flex flex-wrap gap-2">
            <select name="especie" class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
                <option value="">Todas las especies</option>
                <option value="Perro" @selected(request('especie') == 'Perro')>Perro</option>
                <option value="Gato" @selected(request('especie') == 'Gato')>Gato</option>
            </select>
            <input type="text" name="raza" value="{{ request('raza') }}" placeholder="Raza"
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            <input type="number" name="edad_max" value="{{ request('edad_max') }}" placeholder="Edad máx. (meses)"
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Filtrar</button>
        </form>

        {{-- Grilla: el estilo inline asegura las columnas aunque Tailwind no compile esta vista --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
             style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;">
            @forelse($mascotas as $m)
                @php($mia = $mias[$m->id] ?? null)

                <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900"
                     style="min-width:0;">

                    {{-- Foto: proporción fija 4:3, se adapta al ancho de la tarjeta sin deformarse --}}
                    @if($m->foto)
                        <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nombre }}"
                             loading="lazy"
                             class="mb-3 w-full rounded-lg object-cover object-center"
                             style="display:block;width:100%;aspect-ratio:4/3;height:auto;object-fit:cover;object-position:center;border-radius:0.5rem;margin-bottom:0.75rem;">
                    @else
                        <div class="mb-3 flex w-full items-center justify-center rounded-lg bg-zinc-100 text-sm text-zinc-400 dark:bg-zinc-800"
                             style="width:100%;aspect-ratio:4/3;border-radius:0.5rem;margin-bottom:0.75rem;display:flex;align-items:center;justify-content:center;">
                            Sin foto
                        </div>
                    @endif

                    <div class="flex items-start justify-between">
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $m->nombre }}</h2>
                        <span class="text-xs">{{ $m->especie }}</span>
                    </div>

                    <p class="mt-2 text-sm text-zinc-500">
                        Raza: <b>{{ $m->raza }}</b> · Edad: <b>{{ $m->edad_meses }} meses</b> · Sexo: <b>{{ $m->sexo }}</b>
                    </p>
                    <p class="mt-1 text-sm text-zinc-500">Carácter: {{ $m->caracter }}</p>
                    <p class="mt-1 text-sm text-zinc-500">Requisitos: {{ $m->requisitos_adopcion }}</p>

                    <p class="mt-3 text-sm">Estado: <b>{{ str_replace('_', ' ', $m->estado) }}</b></p>

                    @if($m->estado == 'Disponible')
                        @if($mia && $mia->estado == 'Rechazada')
                            <p class="mt-2 text-sm text-red-600">Tu solicitud anterior fue rechazada.</p>
                        @endif

                        <form method="POST" action="{{ route('adoptante.solicitar', $m) }}" class="mt-4 space-y-2">
                            @csrf
                            <textarea name="motivo" rows="3" required minlength="10"
                                placeholder="¿Por qué quieres adoptar a {{ $m->nombre }}? (mínimo 10 caracteres)"
                                class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:bg-zinc-800 dark:text-white"></textarea>
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                Solicitar adopción
                            </button>
                        </form>

                    @elseif($m->estado == 'En_Proceso')
                        @if($mia && in_array($mia->estado, ['Pendiente', 'En_Evaluacion']))
                            <p class="mt-2 text-sm">Tu solicitud está en trámite.</p>
                        @else
                            <p class="mt-2 text-sm">Otro adoptante está tramitando esta mascota.</p>
                        @endif

                    @else
                        @if($mia && $mia->estado == 'Aprobada')
                            <p class="mt-2 text-sm text-green-600">¡Tu solicitud fue aprobada!</p>
                        @else
                            <p class="mt-2 text-sm">Esta mascota ya fue adoptada.</p>
                        @endif
                    @endif
                </div>
            @empty
                <p class="col-span-full text-center text-sm text-zinc-500" style="grid-column:1/-1;">No hay mascotas.</p>
            @endforelse
        </div>
    </div>
</x-layouts::app>