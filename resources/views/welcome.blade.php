<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adopción de Mascotas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-6 text-zinc-900 dark:bg-zinc-900 dark:text-white">
    <div class="max-w-xl space-y-6 text-center">
        <h1 class="text-4xl font-bold">🐾 Adopción de Mascotas</h1>
        <p class="text-zinc-500">
            Refugios y protectoras registran animales, los adoptantes envían solicitudes y los administradores coordinan visitas o entrevistas.
        </p>
        <div class="flex justify-center gap-3">
            <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">Iniciar sesión</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="rounded-lg border border-zinc-300 px-6 py-3 font-semibold dark:border-zinc-700">Registrarme</a>
            @endif
        </div>
    </div>
</body>
</html>