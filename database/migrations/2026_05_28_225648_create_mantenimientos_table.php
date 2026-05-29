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
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id('id_mantenimiento');
            $table->foreignId('id_equipo')->constrained('equipos', 'id_equipo')->cascadeOnDelete();
            $table->string('tipo_mantenimiento');
            $table->text('descripcion_falla')->nullable();
            $table->text('acciones_realizadas')->nullable();
            $table->date('fecha_mantenimiento');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
