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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id') // ID del usuario relacionado
                  ->constrained()       // Referencia a la tabla 'users'
                  ->onDelete('cascade'); // Si se borra el usuario, se borran sus reservas
            $table->string('nombre_persona');
            $table->string('num_telefono');
            $table->string('nombre_animal');
            $table->string('raza_animal')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->string('estado')->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
