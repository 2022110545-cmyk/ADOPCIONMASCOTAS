<x-layouts::app :title="__('Solicitudes recibidas')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Solicitudes recibidas</h1>
            <a href="{{ route('refugio.mascotas') }}"
               class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-200">
                Mis mascotas
            </a>
        </div>

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Adoptante</th>
                        <th class="px-4 py-3">Mascota</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($solicitudes as $s)
                        @php $estado = $s->estado ?: 'Pendiente'; @endphp
                        <tr class="text-zinc-700 dark:text-zinc-200">
                            <td class="px-4 py-3">#{{ $s->id }}</td>
                            <td class="px-4 py-3">{{ $s->user->name }}</td>
                            <td class="px-4 py-3">{{ $s->mascota->nombre }}</td>
                            <td class="px-4 py-3">{{ $s->motivo }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                                    {{ $estado === 'Aprobada' ? 'bg-green-100 text-green-800' : ($estado === 'Rechazada' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $estado }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('refugio.estado', $s->id) }}" class="flex gap-2">
                                    @csrf
                                    <button name="estado" value="Aprobada" class="rounded-lg bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">Aprobar</button>
                                    <button name="estado" value="Rechazada" class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">Rechazar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Aún no hay solicitudes para tus mascotas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>