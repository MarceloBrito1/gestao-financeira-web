<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

/**
 * Controlador de Categorias
 * Gerencia o CRUD de categorias financeiras.
 */
class CategoriaController extends Controller
{
    /**
     * Lista todas as categorias.
     */
    public function index()
    {
        $categorias = Categoria::withCount('transacoes')->orderBy('nome')->paginate(15);
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Exibe o formulário de criação de nova categoria.
     */
    public function create()
    {
        return view('categorias.create');
    }

    /**
     * Salva uma nova categoria.
     */
    public function store(Request $request)
    {
        $validados = $request->validate([
            'nome' => 'required|string|max:100|unique:categorias,nome',
            'tipo' => 'required|in:receita,despesa,ambos',
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.unique'   => 'Já existe uma categoria com este nome.',
            'tipo.required' => 'O tipo é obrigatório.',
        ]);

        Categoria::create($validados);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Exibe o formulário de edição de uma categoria.
     */
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Atualiza uma categoria existente.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validados = $request->validate([
            'nome' => 'required|string|max:100|unique:categorias,nome,' . $categoria->id,
            'tipo' => 'required|in:receita,despesa,ambos',
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.unique'   => 'Já existe uma categoria com este nome.',
            'tipo.required' => 'O tipo é obrigatório.',
        ]);

        $categoria->update($validados);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remove uma categoria.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria excluída com sucesso!');
    }
}
