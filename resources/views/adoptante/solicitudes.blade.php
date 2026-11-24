<x-layouts::app :title="__('Mis solicitudes')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Mis solicitudes</h1>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Mascota</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Visita / Entrevista</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($solicitudes as $s)
                        <tr class="text-zinc-700 dark:text-zinc-200">
                            <td class="px-4 py-3">#{{ $s->id }}</td>
                            <td class="px-4 py-3">{{ $s->mascota->nombre }}</td>
                            <td class="px-4 py-3">{{ $s->motivo }}</td>
                            <td class="px-4 py-3">{{ $s->fecha }}</td>
                            <td class="px-4 py-3">{{ str_replace('_', ' ', $s->estado) }}</td>
                            <td class="px-4 py-3">
                                @forelse($s->visitas as $v)
                                    <p>{{ $v->tipo }}: {{ $v->fecha_hora }} ({{ $v->estado }})</p>
                                @empty
                                    Sin programar
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Aún no enviaste solicitudes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>