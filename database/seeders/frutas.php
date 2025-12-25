<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class frutas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        for ($i = 0; $i < 10; $i++) {
            DB::table('frutas')->insert([
                'nombre' => 'Fruta ' . $i,
                'color' => 'Color ' . $i,
                'peso' => rand(100, 500), // peso aleatorio entre 100 y 500 gramos
            ]);
        }
        $this->command->info('Se han insertado 10 frutas correctamente.'); //para mostrar un mensaje en consola
    }
}
