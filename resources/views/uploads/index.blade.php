@extends('layouts.app')

@section('title', 'Uploads de Arquivos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0">Gerencie seus extratos e relatórios fiscais</p>
        <a href="{{ route('uploads.create') }}" class="btn btn-primary">
            <i class="bi bi-cloud-upload me-1"></i> Novo Upload
        </a>
    </div>

    <!-- Cards de tipos de arquivo -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 bg-primary bg-opacity-10 text-center p-3">
                <i class="bi bi-file-earmark-spreadsheet fs-2 text-primary mb-2"></i>
                <h6 class="text-primary mb-0">CSV / Excel</h6>
                <small class="text-muted">Extratos em planilha</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-danger bg-opacity-10 text-center p-3">
                <i class="bi bi-file-earmark-pdf fs-2 text-danger mb-2"></i>
                <h6 class="text-danger mb-0">PDF</h6>
                <small class="text-muted">Documentos fiscais</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-success bg-opacity-10 text-center p-3">
                <i class="bi bi-file-earmark-text fs-2 text-success mb-2"></i>
                <h6 class="text-success mb-0">OFX</h6>
                <small class="text-muted">Formato bancário</small>
            </div>
        </div>
    </div>

    <!-- Tabela de arquivos -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-folder2-open me-2 text-primary"></i>Arquivos Enviados
            </h6>
        </div>
        <div class="card-body p-0">
            @if($arquivos->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-cloud-upload fs-1 mb-2 d-block"></i>
                    <p>Nenhum arquivo enviado ainda.</p>
                    <a href="{{ route('uploads.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-cloud-upload me-1"></i>Fazer Upload
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nome do Arquivo</th>
                                <th>Tipo</th>
                                <th>Extensão</th>
                                <th>Tamanho</th>
                                <th>Data de Envio</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($arquivos as $arquivo)
                                <tr>
                                    <td>
                                        <i class="bi bi-file-earmark me-2 text-muted"></i>
                                        {{ $arquivo->nome_arquivo }}
                                    </td>
                                    <td>
                                        @if($arquivo->tipo === 'extrato')
                                            <span class="badge bg-primary">Extrato</span>
                                        @elseif($arquivo->tipo === 'relatorio_fiscal')
                                            <span class="badge bg-warning text-dark">Relatório Fiscal</span>
                                        @else
                                            <span class="badge bg-secondary">Outro</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light text-dark text-uppercase">{{ $arquivo->extensao }}</span></td>
                                    <td class="text-muted small">{{ $arquivo->tamanhoFormatado() }}</td>
                                    <td class="text-muted small">{{ $arquivo->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('uploads.destroy', $arquivo) }}"
                                              onsubmit="return confirm('Deseja excluir este arquivo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-3 border-top">
                    {{ $arquivos->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
