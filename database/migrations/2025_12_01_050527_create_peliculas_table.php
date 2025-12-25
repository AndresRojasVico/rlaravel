<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peliculas', function (Blueprint $table) {

            //definir columnas 
            $table->increments('id');
            $table->string('titulo', 255);
            $table->text('descripcion', 255)->nullable();
            $table->date('fecha_lanzamiento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peliculas', function (Blueprint $table) {
            //eliminar la tabla peliculas
            Schema::dropIfExists('peliculas');
        });
    }
};
