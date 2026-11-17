<x-layouts::auth :title="__('Crear cuenta')">
    <div class="flex flex-col gap-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">🐾 Crear cuenta de adoptante</h1>
            <p class="mt-1 text-sm text-zinc-500">Regístrate para solicitar una adopción</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4">
            @csrf

            <div class="space-y-1">
                <label for="name" class="text-sm font-medium text-zinc-900 dark:text-white">Nombre completo</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       autocomplete="name" placeholder="Tu nombre"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <div class="space-y-1">
                <label for="email" class="text-sm font-medium text-zinc-900 dark:text-white">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       autocomplete="email" placeholder="correo@ejemplo.com"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <div class="space-y-1">
                <label for="password" class="text-sm font-medium text-zinc-900 dark:text-white">Contraseña</label>
                <input id="password" type="password" name="password" required
                       autocomplete="new-password" placeholder="Contraseña"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <div class="space-y-1">
                <label for="password_confirmation" class="text-sm font-medium text-zinc-900 dark:text-white">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       autocomplete="new-password" placeholder="Repite la contraseña"
                       class="w-full rounded-lg border border-zinc-300 p-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
            </div>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Registrarme
            </button>
        </form>

        <p class="text-center text-sm text-zinc-500">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600">Inicia sesión</a>
        </p>
    </div>
</x-layouts::auth>