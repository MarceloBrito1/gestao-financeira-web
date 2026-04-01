<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de arquivos de upload (extratos e relatórios).
     */
    public function up(): void
    {
        Schema::create('arquivos_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário que fez o upload
            $table->string('nome_arquivo');                                    // Nome original do arquivo
            $table->enum('tipo', ['extrato', 'relatorio_fiscal', 'outro']);   // Tipo do arquivo
            $table->string('caminho');                                         // Caminho no storage
            $table->string('extensao', 10)->nullable();                        // Extensão do arquivo
            $table->bigInteger('tamanho')->nullable();                         // Tamanho em bytes
            $table->timestamps();
        });
    }

    /**
     * Desfaz a criação da tabela de arquivos de upload.
     */
    public function down(): void
    {
        Schema::dropIfExists('arquivos_uploads');
    }
};
