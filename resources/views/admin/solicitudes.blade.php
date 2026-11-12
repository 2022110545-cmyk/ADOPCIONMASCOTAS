<x-layouts::app :title="__('Solicitudes')">
    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Solicitudes</h1>

        <table class="w-full text-left">
            <tr>
                <th>Código</th>
                <th>Adoptante</th>
                <th>Mascota</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            @foreach($solicitudes as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->user->name }}</td>
                    <td>{{ $s->mascota->nombre }}</td>
                    <td>{{ $s->motivo }}</td>
                    <td>{{ $s->estado }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.estado', $s->id) }}">
                            @csrf
                            <button name="estado" value="Aprobada">Aprobar</button>
                            <button name="estado" value="Rechazada">Rechazar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</x-layouts::app>