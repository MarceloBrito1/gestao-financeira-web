@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Gerencie as categorias de transações</p>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Nova Categoria
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($categorias->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-tags fs-1 mb-2 d-block"></i>
                    <p>Nenhuma categoria cadastrada.</p>
                    <a href="{{ route('categorias.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Criar Categoria
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Tipo</th>
                                <th class="text-center">Transações</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $categoria)
                                <tr>
                                    <td class="fw-semibold">{{ $categoria->nome }}</td>
                                    <td>
                                        @if($categoria->tipo === 'receita')
                                            <span class="badge badge-receita">Receita</span>
                                        @elseif($categoria->tipo === 'despesa')
                                            <span class="badge badge-despesa">Despesa</span>
                                        @else
                                            <span class="badge bg-secondary">Ambos</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">{{ $categoria->transacoes_count }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('categorias.edit', $categoria) }}"
                                               class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                                  onsubmit="return confirm('Deseja excluir esta categoria?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Excluir"
                                                    {{ $categoria->transacoes_count > 0 ? 'disabled title=Possui transações vinculadas' : '' }}>
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-3 border-top">
                    {{ $categorias->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
