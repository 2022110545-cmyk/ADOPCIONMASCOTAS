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
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('refugio_id')->constrained('refugios')->onDelete('cascade');
            $table->string('nombre');
            $table->string('especie');
            $table->string('raza');
            $table->unsignedInteger('edad_meses');
            $table->string('sexo');
            $table->text('caracter');
            $table->text('requisitos_adopcion');
            $table->enum('estado', ['Disponible', 'En_Proceso', 'Adoptada', 'Retirada'])
                  ->default('Disponible');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};