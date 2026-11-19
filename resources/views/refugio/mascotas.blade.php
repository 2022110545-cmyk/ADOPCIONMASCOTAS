<x-layouts::app :title="__('Mis mascotas')">
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Mis mascotas</h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('refugio.registrar') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Registrar mascota
                </a>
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

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Especie</th>
                        <th class="px-4 py-3">Raza</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Solicitud</th>
                        <th class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($mascotas as $m)
                        @php
                            $ultima = $m->solicitudes->last();
                            $colorEstado = match ($m->estado) {
                                'Disponible' => 'bg-green-100 text-green-800',
                                'En_Proceso' => 'bg-amber-100 text-amber-800',
                                'Adoptada'   => 'bg-indigo-100 text-indigo-800',
                                default      => 'bg-zinc-100 text-zinc-800',
                            };
                        @endphp
                        <tr class="text-zinc-700 dark:text-zinc-200">
                            <td class="px-4 py-3">
                                @if($m->foto)
                                    <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nombre }}"
                                         style="width:48px;height:48px;object-fit:cover;"
                                         class="h-12 w-12 rounded-lg object-cover">
                                @else
                                    <div style="width:48px;height:48px;"
                                         class="flex h-12 w-12 items-center justify-center rounded-lg bg-zinc-200 text-center text-[10px] leading-tight text-zinc-500 dark:bg-zinc-700">
                                        Sin foto
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $m->nombre }}</td>
                            <td class="px-4 py-3">{{ $m->especie }}</td>
                            <td class="px-4 py-3">{{ $m->raza }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $colorEstado }}">
                                    {{ str_replace('_', ' ', $m->estado) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-zinc-500">
                                {{ $ultima ? str_replace('_', ' ', $ultima->estado) : 'Sin solicitudes' }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('refugio.editar', $m) }}"
                                   class="rounded-lg border border-indigo-600 px-3 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-zinc-500">Aún no registraste mascotas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>