<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reservas', function (Blueprint $table) {
            $table->string('nombre_animal')->nullable()->change();
            $table->string('raza_animal')->nullable()->change();
        });
    }

    public function down(): void {
        Schema::table('reservas', function (Blueprint $table) {
            $table->string('nombre_animal')->nullable(false)->change();
            // Si era nullable antes, ajusta según necesidad
        });
    }
};
