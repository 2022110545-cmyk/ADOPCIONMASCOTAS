<x-layouts::app :title="__('Mis mascotas')">
    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Mis mascotas</h1>

        <table class="w-full text-left">
            <tr>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Estado</th>
            </tr>
            @foreach($mascotas as $m)
                <tr>
                    <td>{{ $m->nombre }}</td>
                    <td>{{ $m->especie }}</td>
                    <td>{{ $m->raza }}</td>
                    <td>{{ $m->estado }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</x-layouts::app>