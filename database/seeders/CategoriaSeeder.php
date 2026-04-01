<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/**
 * Seeder de Categorias
 * Popula a tabela de categorias com dados iniciais.
 */
class CategoriaSeeder extends Seeder
{
    /**
     * Executa o seeder de categorias.
     */
    public function run(): void
    {
        $categorias = [
            ['nome' => 'Salário',           'tipo' => 'receita'],
            ['nome' => 'Freelance',         'tipo' => 'receita'],
            ['nome' => 'Investimentos',     'tipo' => 'receita'],
            ['nome' => 'Outros Rendimentos','tipo' => 'receita'],
            ['nome' => 'Alimentação',       'tipo' => 'despesa'],
            ['nome' => 'Transporte',        'tipo' => 'despesa'],
            ['nome' => 'Moradia',           'tipo' => 'despesa'],
            ['nome' => 'Saúde',             'tipo' => 'despesa'],
            ['nome' => 'Educação',          'tipo' => 'despesa'],
            ['nome' => 'Lazer',             'tipo' => 'despesa'],
            ['nome' => 'Vestuário',         'tipo' => 'despesa'],
            ['nome' => 'Contas e Serviços', 'tipo' => 'despesa'],
            ['nome' => 'Impostos',          'tipo' => 'despesa'],
            ['nome' => 'Geral',             'tipo' => 'ambos'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(['nome' => $categoria['nome']], $categoria);
        }
    }
}
