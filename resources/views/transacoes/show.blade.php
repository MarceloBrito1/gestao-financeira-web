@extends('layouts.app')

@section('title', 'Detalhes da Transação')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Detalhes da Transação
                    </h6>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Descrição</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $transacao->descricao }}</dd>

                        <dt class="col-sm-4 text-muted">Valor</dt>
                        <dd class="col-sm-8 fw-bold {{ $transacao->tipo === 'receita' ? 'text-success' : 'text-danger' }}">
                            {{ $transacao->tipo === 'receita' ? '+' : '-' }}
                            R$ {{ number_format($transacao->valor, 2, ',', '.') }}
                        </dd>

                        <dt class="col-sm-4 text-muted">Tipo</dt>
                        <dd class="col-sm-8">
                            @if($transacao->tipo === 'receita')
                                <span class="badge badge-receita">Receita</span>
                            @else
                                <span class="badge badge-despesa">Despesa</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Data</dt>
                        <dd class="col-sm-8">{{ $transacao->data->format('d/m/Y') }}</dd>

                        <dt class="col-sm-4 text-muted">Categoria</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-secondary">
                                {{ $transacao->categoria->nome ?? 'Sem categoria' }}
                            </span>
                        </dd>

                        @if($transacao->observacao)
                            <dt class="col-sm-4 text-muted">Observação</dt>
                            <dd class="col-sm-8">{{ $transacao->observacao }}</dd>
                        @endif

                        <dt class="col-sm-4 text-muted">Criado em</dt>
                        <dd class="col-sm-8 text-muted small">{{ $transacao->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('transacoes.edit', $transacao) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Editar
                    </a>
                    <a href="{{ route('transacoes.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
