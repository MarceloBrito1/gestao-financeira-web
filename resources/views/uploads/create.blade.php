@extends('layouts.app')

@section('title', 'Upload de Arquivo')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-cloud-upload me-2 text-primary"></i>Enviar Arquivo
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Informações sobre formatos aceitos -->
                    <div class="alert alert-info d-flex align-items-start mb-4">
                        <i class="bi bi-info-circle-fill me-2 mt-1 flex-shrink-0"></i>
                        <div>
                            <strong>Formatos aceitos:</strong> CSV, PDF, OFX, XLSX, XLS<br>
                            <strong>Tamanho máximo:</strong> 10 MB por arquivo
                        </div>
                    </div>

                    <form method="POST" action="{{ route('uploads.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Tipo do arquivo -->
                        <div class="mb-3">
                            <label for="tipo" class="form-label fw-semibold">
                                Tipo de Arquivo <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('tipo') is-invalid @enderror"
                                    id="tipo" name="tipo" required>
                                <option value="">Selecione o tipo...</option>
                                <option value="extrato" {{ old('tipo') === 'extrato' ? 'selected' : '' }}>
                                    Extrato Bancário
                                </option>
                                <option value="relatorio_fiscal" {{ old('tipo') === 'relatorio_fiscal' ? 'selected' : '' }}>
                                    Relatório Fiscal
                                </option>
                                <option value="outro" {{ old('tipo') === 'outro' ? 'selected' : '' }}>
                                    Outro
                                </option>
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Campo de arquivo -->
                        <div class="mb-4">
                            <label for="arquivo" class="form-label fw-semibold">
                                Arquivo <span class="text-danger">*</span>
                            </label>

                            <!-- Área de drag-and-drop visual -->
                            <div class="border-2 border-dashed rounded-3 p-4 text-center bg-light mb-2"
                                 style="border: 2px dashed #dee2e6; cursor: pointer;"
                                 onclick="document.getElementById('arquivo').click()">
                                <i class="bi bi-cloud-arrow-up fs-2 text-muted d-block mb-2"></i>
                                <p class="mb-1 fw-semibold text-muted">Clique para selecionar o arquivo</p>
                                <small class="text-muted">ou arraste e solte aqui</small>
                                <div id="nome-arquivo" class="mt-2 text-primary small"></div>
                            </div>

                            <input type="file" class="form-control @error('arquivo') is-invalid @enderror"
                                   id="arquivo" name="arquivo"
                                   accept=".csv,.pdf,.ofx,.xlsx,.xls"
                                   style="display: none;"
                                   onchange="mostrarNomeArquivo(this)">
                            @error('arquivo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-upload me-1"></i>Enviar Arquivo
                            </button>
                            <a href="{{ route('uploads.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Exibe o nome do arquivo selecionado
    function mostrarNomeArquivo(input) {
        const label = document.getElementById('nome-arquivo');
        if (input.files.length > 0) {
            label.textContent = '✓ ' + input.files[0].name;
            label.classList.remove('text-primary');
            label.classList.add('text-success', 'fw-semibold');
        }
    }
</script>
@endpush
