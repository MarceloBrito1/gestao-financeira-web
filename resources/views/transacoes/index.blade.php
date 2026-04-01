@extends('layouts.app')

@section('title', 'Transações')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Gerencie seus lançamentos financeiros</p>
        <a href="{{ route('transacoes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Nova Transação
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-funnel me-2 text-primary"></i>Filtros
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('transacoes.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Tipo</label>
                    <select name="tipo" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        <option value="receita" {{ request('tipo') === 'receita' ? 'selected' : '' }}>Receita</option>
                        <option value="despesa" {{ request('tipo') === 'despesa' ? 'selected' : '' }}>Despesa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Categoria</label>
                    <select name="categoria_id" class="form-select form-select-sm">
                        <option value="">Todas</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Data Inicial</label>
                    <input type="date" name="data_inicio" class="form-control form-control-sm"
                           value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Data Final</label>
                    <input type="date" name="data_fim" class="form-control form-control-sm"
                           value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                    <a href="{{ route('transacoes.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela de Transações -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($transacoes->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 mb-2 d-block"></i>
                    <p>Nenhuma transação encontrada.</p>
                    <a href="{{ route('transacoes.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Adicionar Transação
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Tipo</th>
                                <th class="text-end">Valor</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transacoes as $transacao)
                                <tr>
                                    <td class="text-muted small">{{ $transacao->data->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $transacao->descricao }}</span>
                                        @if($transacao->observacao)
                                            <br><small class="text-muted">{{ Str::limit($transacao->observacao, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $transacao->categoria->nome ?? 'Sem categoria' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($transacao->tipo === 'receita')
                                            <span class="badge badge-receita">
                                                <i class="bi bi-arrow-up me-1"></i>Receita
                                            </span>
                                        @else
                                            <span class="badge badge-despesa">
                                                <i class="bi bi-arrow-down me-1"></i>Despesa
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold {{ $transacao->tipo === 'receita' ? 'text-success' : 'text-danger' }}">
                                        {{ $transacao->tipo === 'receita' ? '+' : '-' }}
                                        R$ {{ number_format($transacao->valor, 2, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('transacoes.edit', $transacao) }}"
                                               class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('transacoes.destroy', $transacao) }}"
                                                  onsubmit="return confirm('Deseja excluir esta transação?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Excluir">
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

                <!-- Paginação -->
                <div class="px-3 py-3 border-top d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Mostrando {{ $transacoes->firstItem() }} - {{ $transacoes->lastItem() }}
                        de {{ $transacoes->total() }} transações
                    </small>
                    {{ $transacoes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
