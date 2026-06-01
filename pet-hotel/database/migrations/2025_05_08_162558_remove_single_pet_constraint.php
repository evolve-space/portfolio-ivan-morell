<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropForeign(['mascota_id']);
            $table->dropColumn('mascota_id');
        });
    }

    public function down(): void {
        Schema::table('reservas', function (Blueprint $table) {
            $table->foreignId('mascota_id')->nullable()->constrained('mascotas')->nullOnDelete();
        });
    }
};
