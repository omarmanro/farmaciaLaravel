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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('numero_pedido')->unique();
            $table->enum('estado', ['pendiente', 'procesando', 'completado', 'cancelado'])->default('pendiente');
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamp('fecha_pedido');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Índices para mejorar performance
            $table->index(['user_id', 'estado']);
            $table->index('numero_pedido');
            $table->index('fecha_pedido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};