<?php

namespace Database\Seeders;

use App\Models\Transacao;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder de Transações
 * Popula o banco com um usuário de demonstração e transações de exemplo.
 */
class TransacaoSeeder extends Seeder
{
    /**
     * Executa o seeder de transações.
     */
    public function run(): void
    {
        // Cria usuário de demonstração
        $usuario = User::firstOrCreate(
            ['email' => 'demo@gestaofinanceira.com'],
            [
                'name'     => 'Usuário Demo',
                'password' => Hash::make('password'),
            ]
        );

        $categorias = Categoria::all()->keyBy('nome');

        // Transações de exemplo para os últimos 6 meses
        $transacoes = [
            // Mês atual
            ['descricao' => 'Salário Mensal',        'valor' => 5000.00, 'tipo' => 'receita',  'categoria' => 'Salário',           'data' => now()->startOfMonth()->format('Y-m-d')],
            ['descricao' => 'Aluguel',                'valor' => 1200.00, 'tipo' => 'despesa', 'categoria' => 'Moradia',           'data' => now()->startOfMonth()->addDays(2)->format('Y-m-d')],
            ['descricao' => 'Supermercado',           'valor' => 450.00,  'tipo' => 'despesa', 'categoria' => 'Alimentação',       'data' => now()->startOfMonth()->addDays(5)->format('Y-m-d')],
            ['descricao' => 'Plano de Saúde',         'valor' => 300.00,  'tipo' => 'despesa', 'categoria' => 'Saúde',             'data' => now()->startOfMonth()->addDays(7)->format('Y-m-d')],
            ['descricao' => 'Freelance - Site',       'valor' => 800.00,  'tipo' => 'receita', 'categoria' => 'Freelance',         'data' => now()->startOfMonth()->addDays(10)->format('Y-m-d')],
            ['descricao' => 'Internet e TV',          'valor' => 150.00,  'tipo' => 'despesa', 'categoria' => 'Contas e Serviços', 'data' => now()->startOfMonth()->addDays(12)->format('Y-m-d')],
            ['descricao' => 'Combustível',            'valor' => 200.00,  'tipo' => 'despesa', 'categoria' => 'Transporte',        'data' => now()->startOfMonth()->addDays(15)->format('Y-m-d')],
            // Mês anterior
            ['descricao' => 'Salário Mensal',         'valor' => 5000.00, 'tipo' => 'receita', 'categoria' => 'Salário',           'data' => now()->subMonth()->startOfMonth()->format('Y-m-d')],
            ['descricao' => 'Aluguel',                'valor' => 1200.00, 'tipo' => 'despesa', 'categoria' => 'Moradia',           'data' => now()->subMonth()->startOfMonth()->addDays(2)->format('Y-m-d')],
            ['descricao' => 'Restaurante',            'valor' => 180.00,  'tipo' => 'despesa', 'categoria' => 'Alimentação',       'data' => now()->subMonth()->startOfMonth()->addDays(8)->format('Y-m-d')],
            ['descricao' => 'Dividendos',             'valor' => 350.00,  'tipo' => 'receita', 'categoria' => 'Investimentos',     'data' => now()->subMonth()->startOfMonth()->addDays(15)->format('Y-m-d')],
            ['descricao' => 'Roupas',                 'valor' => 220.00,  'tipo' => 'despesa', 'categoria' => 'Vestuário',         'data' => now()->subMonth()->startOfMonth()->addDays(20)->format('Y-m-d')],
            // 2 meses atrás
            ['descricao' => 'Salário Mensal',         'valor' => 5000.00, 'tipo' => 'receita', 'categoria' => 'Salário',           'data' => now()->subMonths(2)->startOfMonth()->format('Y-m-d')],
            ['descricao' => 'Aluguel',                'valor' => 1200.00, 'tipo' => 'despesa', 'categoria' => 'Moradia',           'data' => now()->subMonths(2)->startOfMonth()->addDays(2)->format('Y-m-d')],
            ['descricao' => 'Curso Online',           'valor' => 120.00,  'tipo' => 'despesa', 'categoria' => 'Educação',          'data' => now()->subMonths(2)->startOfMonth()->addDays(5)->format('Y-m-d')],
            ['descricao' => 'Cinema e Lazer',         'valor' => 90.00,   'tipo' => 'despesa', 'categoria' => 'Lazer',             'data' => now()->subMonths(2)->startOfMonth()->addDays(18)->format('Y-m-d')],
            ['descricao' => 'Freelance - App',        'valor' => 1500.00, 'tipo' => 'receita', 'categoria' => 'Freelance',         'data' => now()->subMonths(2)->startOfMonth()->addDays(22)->format('Y-m-d')],
        ];

        foreach ($transacoes as $t) {
            $categoriaId = isset($categorias[$t['categoria']]) ? $categorias[$t['categoria']]->id : null;
            Transacao::create([
                'user_id'      => $usuario->id,
                'descricao'    => $t['descricao'],
                'valor'        => $t['valor'],
                'tipo'         => $t['tipo'],
                'categoria_id' => $categoriaId,
                'data'         => $t['data'],
            ]);
        }
    }
}
