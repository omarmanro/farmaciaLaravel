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
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('codigo_medicamento')->unique();
            $table->string('laboratorio');
            $table->date('fecha_vencimiento');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices para mejorar performance
            $table->index(['activo', 'stock']);
            $table->index('nombre');
            $table->index('codigo_medicamento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};