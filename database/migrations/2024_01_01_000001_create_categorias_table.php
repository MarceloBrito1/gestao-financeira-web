<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de categorias financeiras.
     */
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome');           // Nome da categoria
            $table->enum('tipo', ['receita', 'despesa', 'ambos'])->default('ambos'); // Tipo da categoria
            $table->timestamps();
        });
    }

    /**
     * Desfaz a criação da tabela de categorias.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
