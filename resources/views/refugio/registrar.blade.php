<x-layouts::app :title="__('Registrar mascota')">
    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Registrar mascota</h1>

        <form method="POST" action="{{ route('refugio.guardar') }}">
            @csrf
            <p>Nombre: <input type="text" name="nombre" required></p>
            <p>Especie: <input type="text" name="especie" required></p>
            <p>Raza: <input type="text" name="raza" required></p>
            <p>Edad (meses): <input type="number" name="edad_meses" required></p>
            <p>Sexo:
                <select name="sexo">
                    <option>Macho</option>
                    <option>Hembra</option>
                </select>
            </p>
            <p>Carácter: <input type="text" name="caracter" required></p>
            <p>Requisitos: <input type="text" name="requisitos_adopcion" required></p>
            <button type="submit">Guardar</button>
        </form>
    </div>
</x-layouts::app>