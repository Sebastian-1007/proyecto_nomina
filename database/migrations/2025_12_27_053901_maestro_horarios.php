<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periodo_id')->constrained('periodos');
            $table->foreignId('maestro_id')->constrained('maestros');   
            $table->string('materia_nombre'); // ✅ CAMPO AGREGADO - Nombre de la materia
            $table->string('grupo');
            $table->string('aula');
            $table->enum('dia', ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes']);
            $table->string('horario'); // Almacenará rangos como "9-10", "10-11", etc.
            $table->integer('total_horas_semana')->default(0);
            $table->timestamps();
            
            // Índices para mejor performance
            $table->index(['periodo_id', 'maestro_id']);
            $table->index(['maestro_id', 'periodo_id']);
            $table->index(['dia', 'horario']);
            $table->index('materia_nombre'); // ✅ ÍNDICE AGREGADO
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};