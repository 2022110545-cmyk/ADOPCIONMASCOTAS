<x-layouts::app :title="__('Mis solicitudes')">
    <div class="mx-auto w-full max-w-4xl space-y-6 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Mis solicitudes</h1>
            <a href="{{ route('adoptante.catalogo') }}"
               class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-200">
                Ver catálogo
            </a>
        </div>

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('ok') }}</div>
        @endif

        <div class="space-y-3">
            @forelse($solicitudes as $s)
                @php $estado = $s->estado ?: 'Pendiente'; @endphp
                <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $s->mascota->nombre }}</h2>
                            <p class="text-sm text-zinc-500">Enviada el {{ \Illuminate\Support\Carbon::parse($s->fecha)->format('d/m/Y') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-medium
                            {{ $estado === 'Aprobada' ? 'bg-green-100 text-green-800' : ($estado === 'Rechazada' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $estado }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-300">
                        <span class="font-medium">Tu motivo:</span> {{ $s->motivo }}
                    </p>

                    <p class="mt-3 rounded-lg bg-zinc-50 p-3 text-sm text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                        @if ($estado === 'Aprobada')
                            ¡Felicidades! Tu solicitud fue aprobada. El equipo coordinará contigo una visita o entrevista.
                        @elseif ($estado === 'Rechazada')
                            Tu solicitud no fue aprobada esta vez. Puedes revisar otras mascotas en el catálogo.
                        @else
                            Tu solicitud está en revisión. Te avisaremos cuando haya una respuesta.
                        @endif
                    </p>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500 dark:border-zinc-700">
                    Aún no has enviado solicitudes.
                </p>
            @endforelse
        </div>
    </div>
</x-layouts::app>