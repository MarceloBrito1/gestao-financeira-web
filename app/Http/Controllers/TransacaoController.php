<?php

namespace App\Http\Controllers;

use App\Models\Transacao;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de Transações Financeiras
 * Gerencia o CRUD completo de lançamentos financeiros.
 */
class TransacaoController extends Controller
{
    /**
     * Lista todas as transações com filtros opcionais.
     */
    public function index(Request $request)
    {
        $query = Transacao::where('user_id', Auth::id())->with('categoria');

        // Filtro por tipo (receita/despesa)
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por categoria
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        // Filtro por data inicial
        if ($request->filled('data_inicio')) {
            $query->whereDate('data', '>=', $request->data_inicio);
        }

        // Filtro por data final
        if ($request->filled('data_fim')) {
            $query->whereDate('data', '<=', $request->data_fim);
        }

        $transacoes = $query->orderBy('data', 'desc')->paginate(15)->withQueryString();
        $categorias = Categoria::orderBy('nome')->get();

        return view('transacoes.index', compact('transacoes', 'categorias'));
    }

    /**
     * Exibe o formulário de criação de nova transação.
     */
    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('transacoes.create', compact('categorias'));
    }

    /**
     * Salva uma nova transação no banco de dados.
     */
    public function store(Request $request)
    {
        $validados = $request->validate([
            'descricao'    => 'required|string|max:255',
            'valor'        => 'required|numeric|min:0.01',
            'tipo'         => 'required|in:receita,despesa',
            'categoria_id' => 'nullable|exists:categorias,id',
            'data'         => 'required|date',
            'observacao'   => 'nullable|string|max:1000',
        ], [
            'descricao.required' => 'A descrição é obrigatória.',
            'valor.required'     => 'O valor é obrigatório.',
            'valor.min'          => 'O valor deve ser maior que zero.',
            'tipo.required'      => 'O tipo é obrigatório.',
            'data.required'      => 'A data é obrigatória.',
        ]);

        $validados['user_id'] = Auth::id();

        Transacao::create($validados);

        return redirect()->route('transacoes.index')
            ->with('success', 'Transação criada com sucesso!');
    }

    /**
     * Exibe os detalhes de uma transação específica.
     */
    public function show(Transacao $transacao)
    {
        // Garante que o usuário só pode ver suas próprias transações
        $this->authorize('view', $transacao);
        return view('transacoes.show', compact('transacao'));
    }

    /**
     * Exibe o formulário de edição de uma transação.
     */
    public function edit(Transacao $transacao)
    {
        $this->authorize('update', $transacao);
        $categorias = Categoria::orderBy('nome')->get();
        return view('transacoes.edit', compact('transacao', 'categorias'));
    }

    /**
     * Atualiza uma transação existente.
     */
    public function update(Request $request, Transacao $transacao)
    {
        $this->authorize('update', $transacao);

        $validados = $request->validate([
            'descricao'    => 'required|string|max:255',
            'valor'        => 'required|numeric|min:0.01',
            'tipo'         => 'required|in:receita,despesa',
            'categoria_id' => 'nullable|exists:categorias,id',
            'data'         => 'required|date',
            'observacao'   => 'nullable|string|max:1000',
        ], [
            'descricao.required' => 'A descrição é obrigatória.',
            'valor.required'     => 'O valor é obrigatório.',
            'valor.min'          => 'O valor deve ser maior que zero.',
            'tipo.required'      => 'O tipo é obrigatório.',
            'data.required'      => 'A data é obrigatória.',
        ]);

        $transacao->update($validados);

        return redirect()->route('transacoes.index')
            ->with('success', 'Transação atualizada com sucesso!');
    }

    /**
     * Remove uma transação do banco de dados.
     */
    public function destroy(Transacao $transacao)
    {
        $this->authorize('delete', $transacao);
        $transacao->delete();

        return redirect()->route('transacoes.index')
            ->with('success', 'Transação excluída com sucesso!');
    }
}
