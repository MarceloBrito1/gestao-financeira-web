<?php

namespace App\Http\Controllers;

use App\Models\Transacao;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de Relatórios Financeiros
 * Gera relatórios com dados financeiros do usuário.
 */
class RelatorioController extends Controller
{
    /**
     * Exibe a página de relatórios financeiros.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $ano = $request->get('ano', now()->year);
        $categorias = Categoria::orderBy('nome')->get();

        // Totais por mês no ano selecionado
        $dadosMensais = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $receitas = Transacao::where('user_id', $userId)
                ->where('tipo', 'receita')
                ->whereYear('data', $ano)
                ->whereMonth('data', $mes)
                ->sum('valor');

            $despesas = Transacao::where('user_id', $userId)
                ->where('tipo', 'despesa')
                ->whereYear('data', $ano)
                ->whereMonth('data', $mes)
                ->sum('valor');

            $dadosMensais[] = [
                'mes'      => $mes,
                'receitas' => $receitas,
                'despesas' => $despesas,
                'saldo'    => $receitas - $despesas,
            ];
        }

        // Distribuição por categoria no ano selecionado
        $distribuicaoCategorias = Categoria::withCount(['transacoes as total_valor' => function ($query) use ($userId, $ano) {
            $query->where('user_id', $userId)
                ->whereYear('data', $ano)
                ->selectRaw('sum(valor)');
        }])->get();

        // Anos disponíveis para o filtro
        $anosDisponiveis = Transacao::where('user_id', $userId)
            ->selectRaw('YEAR(data) as ano')
            ->distinct()
            ->orderBy('ano', 'desc')
            ->pluck('ano')
            ->toArray();

        if (empty($anosDisponiveis)) {
            $anosDisponiveis = [now()->year];
        }

        return view('relatorios.index', compact(
            'dadosMensais',
            'distribuicaoCategorias',
            'categorias',
            'ano',
            'anosDisponiveis'
        ));
    }
}
