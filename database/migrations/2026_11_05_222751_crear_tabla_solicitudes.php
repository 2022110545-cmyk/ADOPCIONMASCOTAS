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
        Schema::create('solicitud_adopciones',function(blueprint $table){
            $table->id();
            $table->foreignId('user_id')->constrained('user')->onDelete('cascade');
            $table->foreignId('mascota_id')->constrained('mascotas')->onDelete('cascade');
            $table->date('fecha');
            $table->text('motivo');
            $table->enum('estado', ['Pendiente', 'En_Evaluacion', 'Aprobada', 'Rechazada','Cancelada'])
            ->default('Pendiente');
            $table->text('Observaciones')
            ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropifexists('Solicitud_Adopciones');
    }
};
