@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-pencil me-2 text-primary"></i>Editar Categoria
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categorias.update', $categoria) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold">
                                Nome <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                   id="nome" name="nome"
                                   value="{{ old('nome', $categoria->nome) }}" required>
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tipo" class="form-label fw-semibold">
                                Tipo <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('tipo') is-invalid @enderror"
                                    id="tipo" name="tipo" required>
                                <option value="receita" {{ old('tipo', $categoria->tipo) === 'receita' ? 'selected' : '' }}>Receita</option>
                                <option value="despesa" {{ old('tipo', $categoria->tipo) === 'despesa' ? 'selected' : '' }}>Despesa</option>
                                <option value="ambos" {{ old('tipo', $categoria->tipo) === 'ambos' ? 'selected' : '' }}>Ambos</option>
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Atualizar
                            </button>
                            <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
