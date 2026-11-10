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
        Schema::create('Visitas',function(blueprint $table){
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitud_aprobaciones')->onDelete('cascade');
            $table->datetime('fecha_hora');
            $table->enum('tipo', ['Visita', 'Entrevista']);
            $table->strin('Estado')->default('Programada');
            $table->timestamps();
            $table->text('resultado')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropifexists('visitas');
    }
};
