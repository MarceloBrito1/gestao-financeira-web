@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Cards de Resumo -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-receita shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-semibold text-uppercase">Total de Receitas</p>
                            <h3 class="text-success fw-bold mb-0">R$ {{ number_format($totalReceitas, 2, ',', '.') }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-arrow-up-circle text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-despesa shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-semibold text-uppercase">Total de Despesas</p>
                            <h3 class="text-danger fw-bold mb-0">R$ {{ number_format($totalDespesas, 2, ',', '.') }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-arrow-down-circle text-danger fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-saldo shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small fw-semibold text-uppercase">Saldo Atual</p>
                            <h3 class="{{ $saldo >= 0 ? 'text-primary' : 'text-danger' }} fw-bold mb-0">
                                R$ {{ number_format($saldo, 2, ',', '.') }}
                            </h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-wallet2 text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row g-4 mb-4">
        <!-- Gráfico de Barras: Receitas vs Despesas -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>Receitas vs Despesas (Últimos 6 Meses)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="graficoBarras" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Pizza: Distribuição por Categoria -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>Por Categoria
                    </h6>
                </div>
                <div class="card-body">
                    @if(count(array_filter($categoriaValores)) > 0)
                        <canvas id="graficoPizza" height="200"></canvas>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-pie-chart fs-1 mb-2 d-block"></i>
                            <p>Sem dados de categorias.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Últimas Transações -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-clock-history me-2 text-primary"></i>Últimas Transações
            </h6>
            <a href="{{ route('transacoes.index') }}" class="btn btn-sm btn-outline-primary">Ver Todas</a>
        </div>
        <div class="card-body p-0">
            @if($ultimasTransacoes->isEmpty())
                <div class="text-center text-muted py-4">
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
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th class="text-end">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimasTransacoes as $transacao)
                                <tr>
                                    <td>{{ $transacao->descricao }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $transacao->categoria->nome ?? 'Sem categoria' }}
                                        </span>
                                    </td>
                                    <td>{{ $transacao->data->format('d/m/Y') }}</td>
                                    <td>
                                        @if($transacao->tipo === 'receita')
                                            <span class="badge badge-receita">Receita</span>
                                        @else
                                            <span class="badge badge-despesa">Despesa</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold {{ $transacao->tipo === 'receita' ? 'text-success' : 'text-danger' }}">
                                        {{ $transacao->tipo === 'receita' ? '+' : '-' }}
                                        R$ {{ number_format($transacao->valor, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Dados para os gráficos
    const meses = @json($meses);
    const receitas = @json($receitasPorMes);
    const despesas = @json($despesasPorMes);
    const categoriaLabels = @json($categoriaLabels);
    const categoriaValores = @json($categoriaValores);

    // Gráfico de Barras: Receitas vs Despesas por Mês
    const ctxBarras = document.getElementById('graficoBarras');
    if (ctxBarras) {
        new Chart(ctxBarras, {
            type: 'bar',
            data: {
                labels: meses,
                datasets: [
                    {
                        label: 'Receitas',
                        data: receitas,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                    {
                        label: 'Despesas',
                        data: despesas,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.dataset.label + ': R$ ' +
                                    ctx.raw.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        });
    }

    // Gráfico de Pizza: Distribuição por Categoria
    const ctxPizza = document.getElementById('graficoPizza');
    if (ctxPizza) {
        const cores = [
            '#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8',
            '#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#6c757d'
        ];
        new Chart(ctxPizza, {
            type: 'doughnut',
            data: {
                labels: categoriaLabels,
                datasets: [{
                    data: categoriaValores,
                    backgroundColor: cores,
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 10, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': R$ ' +
                                    ctx.raw.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
