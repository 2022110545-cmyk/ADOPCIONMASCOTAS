<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-primary">Registrar Mascota (Refugio)</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow border-t-4 border-brand-accent">
            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form onsubmit="alert('Mascota registrada'); return false;">
                @csrf
                <div class="mb-4">
                    <label class="block font-bold text-brand-text">Nombre</label>
                    <input type="text" class="w-full rounded border-gray-300" required>
                </div>
                <button type="submit" class="bg-brand-secondary text-white px-4 py-2 rounded font-bold">Guardar</button>
            </form>
        </div>
    </div>
</x-app-layout>