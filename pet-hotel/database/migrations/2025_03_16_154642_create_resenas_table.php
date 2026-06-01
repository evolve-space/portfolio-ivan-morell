<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('resenas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_usuario')->constrained('users')->onDelete('cascade');
            $table->binary('imagen'); // Imagen en binario (BLOB)
            $table->text('descripcion');
            $table->integer('valoracion')->check('valoracion BETWEEN 1 AND 5');
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('resenas');
    }
};
