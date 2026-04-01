<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Popula o banco de dados com dados iniciais.
     */
    public function run(): void
    {
        // Ordem importa: categorias antes das transações
        $this->call([
            CategoriaSeeder::class,
            TransacaoSeeder::class,
        ]);
    }
}
