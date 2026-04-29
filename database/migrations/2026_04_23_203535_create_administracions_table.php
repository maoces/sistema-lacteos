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
        Schema::create('administracions', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_item');
            $table->enum('categoria', ['insumo', 'maquinaria', 'herramienta']);
            $table->decimal('cantidad_disponible', 10, 2)->default(0.00);
            $table->string('unidad_medida', 20)->nullable(); // Litros, Gramos, etc.
            $table->string('estado_equipo')->default('operativo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administracions');
    }
};
