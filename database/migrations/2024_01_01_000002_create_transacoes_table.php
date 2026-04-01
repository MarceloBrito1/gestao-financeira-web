<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de transações financeiras.
     */
    public function up(): void
    {
        Schema::create('transacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário dono da transação
            $table->string('descricao');                                       // Descrição da transação
            $table->decimal('valor', 10, 2);                                  // Valor da transação
            $table->enum('tipo', ['receita', 'despesa']);                      // Tipo: receita ou despesa
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->onDelete('set null'); // Categoria
            $table->date('data');                                              // Data da transação
            $table->text('observacao')->nullable();                            // Observação opcional
            $table->timestamps();
        });
    }

    /**
     * Desfaz a criação da tabela de transações.
     */
    public function down(): void
    {
        Schema::dropIfExists('transacoes');
    }
};
