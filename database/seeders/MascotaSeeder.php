<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Refugio;
use App\Models\User;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    public function run(): void
    {
        $usuarioRefugio = User::where('email', 'RefugioHuanuco@gmail.com')->first();

        $refugio = Refugio::create([
            'user_id'     => $usuarioRefugio->id,
            'nombre'      => 'Refugio Huánuco',
            'direccion'   => 'Jr. Dos de Mayo 123, Huánuco',
            'telefono'    => '952661529',
            'descripcion' => 'Refugio de perros y gatos rescatados.',
        ]);

        $mascotas = [
            ['Firulais', 'Perro', 'Labrador', 24, 'Macho',  'Juguetón y cariñoso',       'Patio o espacio amplio'],
            ['Misu',     'Gato',  'Siamés',   12, 'Hembra', 'Tranquila e independiente', 'Vivienda cerrada'],
            ['Rocky',    'Perro', 'Mestizo',  36, 'Macho',  'Leal y protector',          'Experiencia previa con perros'],
            ['Luna',     'Gato',  'Angora',    8, 'Hembra', 'Curiosa y sociable',        'Compromiso de esterilización'],
        ];

        foreach ($mascotas as [$nombre, $especie, $raza, $edad, $sexo, $caracter, $requisitos]) {
            Mascota::create([
                'refugio_id'          => $refugio->id,
                'nombre'              => $nombre,
                'especie'             => $especie,
                'raza'                => $raza,
                'edad_meses'          => $edad,
                'sexo'                => $sexo,
                'caracter'            => $caracter,
                'requisitos_adopcion' => $requisitos,
                'estado'              => 'Disponible',
            ]);
        }
    }
}