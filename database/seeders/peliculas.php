<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class peliculas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            DB::table('peliculas')->insert([
                'titulo' => 'Pelicula ' . $i,
                'descripcion' => 'Descripcion de la pelicula ' . $i,
                'fecha_lanzamiento' => '2025-01-' . str_pad(($i % 28) + 1, 2, '0', STR_PAD_LEFT),
            ]);
        }
        $this->command->info('Se han insertado 20 peliculas correctamente.'); //para mostrar un mensaje en consola
    }
}
