<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
        'telefono' => '952661509',
        'rol' => 'Adoptante',
        ]);

        user::create([
        'name' => 'Refugio Huanuco',
        'email'=> 'RefugioHuanuco@gmail.com',
        'password'=> hash::make('contraseña123'),
        'telefono' => '952661529',
        'rol'=> 'Refugio',
        ]);

        User::create([
        'name' =>'Marta Ramos',
        'email' => 'adminref@gmail.com',
        'password' => hash::make('contraseña123'),
        'telefono' => '952661519',
        'rol' => 'Administrador'
        ]);
    }
}
