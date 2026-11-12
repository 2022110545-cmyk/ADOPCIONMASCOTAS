<x-layouts::app :title="__('Coordinar visita')">
    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Coordinar visita</h1>

        <form method="POST" action="{{ route('admin.visita.guardar') }}">
            @csrf
            <p>
                Solicitud:
                <select name="solicitud_id" required>
                    @foreach($solicitudes as $s)
                        <option value="{{ $s->id }}">#{{ $s->id }} - {{ $s->user->name }} / {{ $s->mascota->nombre }}</option>
                    @endforeach
                </select>
            </p>
            <p>
                Tipo:
                <select name="tipo">
                    <option>Visita</option>
                    <option>Entrevista</option>
                </select>
            </p>
            <p>Fecha y hora: <input type="datetime-local" name="fecha_hora" required></p>
            <button type="submit">Programar</button>
        </form>
    </div>
</x-layouts::app>