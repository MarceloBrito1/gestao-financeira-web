@extends('layouts.app')

@section('title', 'Nova Transação')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Nova Transação Financeira
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('transacoes.store') }}">
                        @csrf

                        <div class="row g-3">
                            <!-- Descrição -->
                            <div class="col-12">
                                <label for="descricao" class="form-label fw-semibold">
                                    Descrição <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('descricao') is-invalid @enderror"
                                       id="descricao" name="descricao" value="{{ old('descricao') }}"
                                       placeholder="Ex: Salário, Aluguel, Supermercado..." required>
                                @error('descricao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Valor -->
                            <div class="col-md-4">
                                <label for="valor" class="form-label fw-semibold">
                                    Valor (R$) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control @error('valor') is-invalid @enderror"
                                           id="valor" name="valor" value="{{ old('valor') }}"
                                           step="0.01" min="0.01" placeholder="0,00" required>
                                </div>
                                @error('valor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tipo -->
                            <div class="col-md-4">
                                <label for="tipo" class="form-label fw-semibold">
                                    Tipo <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('tipo') is-invalid @enderror"
                                        id="tipo" name="tipo" required>
                                    <option value="">Selecione...</option>
                                    <option value="receita" {{ old('tipo') === 'receita' ? 'selected' : '' }}>
                                        ↑ Receita
                                    </option>
                                    <option value="despesa" {{ old('tipo') === 'despesa' ? 'selected' : '' }}>
                                        ↓ Despesa
                                    </option>
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Data -->
                            <div class="col-md-4">
                                <label for="data" class="form-label fw-semibold">
                                    Data <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('data') is-invalid @enderror"
                                       id="data" name="data" value="{{ old('data', date('Y-m-d')) }}" required>
                                @error('data')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Categoria -->
                            <div class="col-md-6">
                                <label for="categoria_id" class="form-label fw-semibold">Categoria</label>
                                <select class="form-select @error('categoria_id') is-invalid @enderror"
                                        id="categoria_id" name="categoria_id">
                                    <option value="">Sem categoria</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}"
                                            {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nome }} ({{ ucfirst($categoria->tipo) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Observação -->
                            <div class="col-12">
                                <label for="observacao" class="form-label fw-semibold">Observação</label>
                                <textarea class="form-control @error('observacao') is-invalid @enderror"
                                          id="observacao" name="observacao" rows="3"
                                          placeholder="Observações adicionais (opcional)...">{{ old('observacao') }}</textarea>
                                @error('observacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Salvar Transação
                            </button>
                            <a href="{{ route('transacoes.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
