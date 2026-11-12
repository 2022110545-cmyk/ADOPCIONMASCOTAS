<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Carlo Montes',
            'email' => 'adoptante1@gmail.com',
            'password' => Hash::make('contraseña123'),
            'telefono' => '952661509',
            'rol' => 'Adoptante',
        ]);

        User::create([
            'name' => 'Refugio Huanuco',
            'email' => 'RefugioHuanuco@gmail.com',
            'password' => Hash::make('contraseña123'),
            'telefono' => '952661529',
            'rol' => 'Refugio',
        ]);

        User::create([
            'name' => 'Marta Ramos',
            'email' => 'adminref@gmail.com',
            'password' => Hash::make('contraseña123'),
            'telefono' => '952661519',
            'rol' => 'Administrador',
        ]);
    }
}