<x-layouts::auth :title="__('Iniciar sesión')">
    <div class="flex flex-col gap-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">🐾 Adopción de Mascotas</h1>
            <p class="mt-1 text-sm text-zinc-500">Ingresa tu correo y contraseña para continuar</p>
        </div>

        @if (session('status'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf

            <div class="space-y-1">
                <label for="email" class="text-sm font-medium text-zinc-900 dark:text-white">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="email" placeholder="correo@ejemplo.com"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <div class="space-y-1">
                <label for="password" class="text-sm font-medium text-zinc-900 dark:text-white">Contraseña</label>
                <input id="password" type="password" name="password" required
                       autocomplete="current-password" placeholder="Contraseña"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-200">
                <input type="checkbox" name="remember"> Recordarme
            </label>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Iniciar sesión
            </button>
        </form>

        @if (Route::has('register'))
            <p class="text-center text-sm text-zinc-500">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600">Regístrate</a>
            </p>
        @endif
    </div>
</x-layouts::auth>