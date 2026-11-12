<nav x-data="{ open: false }" class="bg-brand-primary text-white border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-16 items-center">
        <div class="flex gap-6 items-center">
            <a href="{{ route('dashboard') }}" class="font-bold">🐶 Mascotas</a>

            @auth
                @if(auth()->user()->rol === 'ADOPTANTE')
                    <a href="{{ route('adoptante.catalogo') }}" class="text-white">Catálogo</a>
                @endif

                @if(auth()->user()->rol === 'REFUGIO')
                    <a href="{{ route('refugio.mascotas') }}" class="text-white">Mis Mascotas</a>
                    <a href="{{ route('refugio.registrar') }}" class="text-white">Registrar Mascota</a>
                @endif

                @if(auth()->user()->rol === 'ADMINISTRADOR')
                    <a href="{{ route('admin.solicitudes') }}" class="text-white">Gestionar Solicitudes</a>
                    <a href="{{ route('admin.coordinar') }}" class="text-white">Coordinar Visitas</a>
                @endif
            @endauth
        </div>

        <div class="flex items-center gap-4">
            <span class="bg-brand-accent px-2 py-1 text-xs font-bold rounded">{{ auth()->user()->rol }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-300">Cerrar Sesión</button>
            </form>
        </div>
    </div>
</nav>