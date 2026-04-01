<?php

namespace App\Http\Controllers;

use App\Models\Transacao;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador do Dashboard
 * Exibe o resumo financeiro do usuário autenticado.
 */
class DashboardController extends Controller
{
    /**
     * Exibe a página principal do dashboard com resumo financeiro.
     */
    public function index()
    {
        $userId = Auth::id();

        // Calcular totais gerais
        $totalReceitas = Transacao::where('user_id', $userId)
            ->where('tipo', 'receita')
            ->sum('valor');

        $totalDespesas = Transacao::where('user_id', $userId)
            ->where('tipo', 'despesa')
            ->sum('valor');

        $saldo = $totalReceitas - $totalDespesas;

        // Últimas 5 transações
        $ultimasTransacoes = Transacao::where('user_id', $userId)
            ->with('categoria')
            ->orderBy('data', 'desc')
            ->limit(5)
            ->get();

        // Dados para gráfico de barras: receitas vs despesas por mês (últimos 6 meses)
        $meses = [];
        $receitasPorMes = [];
        $despesasPorMes = [];

        for ($i = 5; $i >= 0; $i--) {
            $data = now()->subMonths($i);
            $mes = $data->format('m/Y');
            $meses[] = $mes;

            $receitasPorMes[] = Transacao::where('user_id', $userId)
                ->where('tipo', 'receita')
                ->whereYear('data', $data->year)
                ->whereMonth('data', $data->month)
                ->sum('valor');

            $despesasPorMes[] = Transacao::where('user_id', $userId)
                ->where('tipo', 'despesa')
                ->whereYear('data', $data->year)
                ->whereMonth('data', $data->month)
                ->sum('valor');
        }

        // Dados para gráfico de pizza: distribuição por categoria
        $categorias = Categoria::withCount(['transacoes as total_valor' => function ($query) use ($userId) {
            $query->where('user_id', $userId)->selectRaw('sum(valor)');
        }])->get();

        $categoriaLabels = $categorias->pluck('nome')->toArray();
        $categoriaValores = $categorias->pluck('total_valor')->map(fn($v) => $v ?? 0)->toArray();

        return view('dashboard', compact(
            'totalReceitas',
            'totalDespesas',
            'saldo',
            'ultimasTransacoes',
            'meses',
            'receitasPorMes',
            'despesasPorMes',
            'categoriaLabels',
            'categoriaValores'
        ));
    }
}
