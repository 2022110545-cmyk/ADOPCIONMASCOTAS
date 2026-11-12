<x-layouts::app :title="__('Mis mascotas')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Mis mascotas</h1>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('refugio.solicitudes') }}"
                   class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-200 dark:hover:bg-zinc-800">
                    Solicitudes recibidas
                </a>
                <a href="{{ route('refugio.registrar') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Registrar mascota
                </a>
            </div>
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
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Especie</th>
                        <th class="px-4 py-3">Raza</th>
                        <th class="px-4 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($mascotas as $m)
                        <tr class="text-zinc-700 dark:text-zinc-200">
                            <td class="px-4 py-3">{{ $m->nombre }}</td>
                            <td class="px-4 py-3">{{ $m->especie }}</td>
                            <td class="px-4 py-3">{{ $m->raza }}</td>
                            <td class="px-4 py-3">{{ $m->estado }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-zinc-500">Aún no registraste mascotas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
