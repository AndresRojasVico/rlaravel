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
        Schema::create('frutas', function (Blueprint $table) {
            //
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('color', 50);
            $table->decimal('peso', 8, 2); // peso en gramos
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('frutas', function (Blueprint $table) {
            //
            Schema::dropIfExists('frutas');
        });
    }
};
