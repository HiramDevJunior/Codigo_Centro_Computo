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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id('id_equipo');
            $table->string('tipo_equipo');
            $table->string('num_serie')->unique();
            $table->string('marca');
            $table->string('modelo');
            $table->text('caracteristicas')->nullable();
            $table->string('estado');
            $table->foreignId('ubicacion_id')->constrained('ubicaciones', 'id_ubicacion')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
