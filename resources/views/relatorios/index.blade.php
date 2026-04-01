@extends('layouts.app')

@section('title', 'Relatórios Financeiros')

@section('content')
    <!-- Filtro de Ano -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('relatorios.index') }}" class="d-flex align-items-center gap-3">
                <label class="form-label mb-0 fw-semibold text-nowrap">Ano de referência:</label>
                <select name="ano" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    @foreach($anosDisponiveis as $anoOpcao)
                        <option value="{{ $anoOpcao }}" {{ $anoOpcao == $ano ? 'selected' : '' }}>
                            {{ $anoOpcao }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-filter me-1"></i>Filtrar
                </button>
            </form>
        </div>
    </div>

    <!-- Resumo Anual -->
    @php
        $totalReceitasAno = collect($dadosMensais)->sum('receitas');
        $totalDespesasAno = collect($dadosMensais)->sum('despesas');
        $saldoAno = $totalReceitasAno - $totalDespesasAno;
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-receita shadow-sm text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Total Receitas {{ $ano }}</p>
                    <h4 class="text-success fw-bold">R$ {{ number_format($totalReceitasAno, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-despesa shadow-sm text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Total Despesas {{ $ano }}</p>
                    <h4 class="text-danger fw-bold">R$ {{ number_format($totalDespesasAno, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-saldo shadow-sm text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Saldo do Ano {{ $ano }}</p>
                    <h4 class="{{ $saldoAno >= 0 ? 'text-primary' : 'text-danger' }} fw-bold">
                        R$ {{ number_format($saldoAno, 2, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row g-4 mb-4">
        <!-- Gráfico de Barras Anual -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>Receitas vs Despesas por Mês - {{ $ano }}
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="graficoAnual" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Pizza por Categoria -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>Por Categoria - {{ $ano }}
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $catComValor = $distribuicaoCategorias->filter(fn($c) => $c->total_valor > 0);
                    @endphp
                    @if($catComValor->isNotEmpty())
                        <canvas id="graficoCategorias" height="220"></canvas>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-pie-chart fs-1 mb-2 d-block"></i>
                            <p>Sem dados para {{ $ano }}.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela Mensal Detalhada -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-table me-2 text-primary"></i>Detalhamento Mensal - {{ $ano }}
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mês</th>
                            <th class="text-end text-success">Receitas</th>
                            <th class="text-end text-danger">Despesas</th>
                            <th class="text-end">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $mesesNomes = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                        @endphp
                        @foreach($dadosMensais as $dado)
                            <tr>
                                <td class="fw-semibold">{{ $mesesNomes[$dado['mes'] - 1] }}/{{ $ano }}</td>
                                <td class="text-end text-success">
                                    R$ {{ number_format($dado['receitas'], 2, ',', '.') }}
                                </td>
                                <td class="text-end text-danger">
                                    R$ {{ number_format($dado['despesas'], 2, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold {{ $dado['saldo'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                    R$ {{ number_format($dado['saldo'], 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td class="fw-bold">TOTAL</td>
                            <td class="text-end fw-bold text-success">R$ {{ number_format($totalReceitasAno, 2, ',', '.') }}</td>
                            <td class="text-end fw-bold text-danger">R$ {{ number_format($totalDespesasAno, 2, ',', '.') }}</td>
                            <td class="text-end fw-bold {{ $saldoAno >= 0 ? 'text-primary' : 'text-danger' }}">
                                R$ {{ number_format($saldoAno, 2, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const mesesNomes = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    const dadosMensais = @json($dadosMensais);
    const labels = dadosMensais.map(d => mesesNomes[d.mes - 1]);
    const receitas = dadosMensais.map(d => d.receitas);
    const despesas = dadosMensais.map(d => d.despesas);

    // Gráfico de Barras Anual
    const ctxAnual = document.getElementById('graficoAnual');
    if (ctxAnual) {
        new Chart(ctxAnual, {
            type: 'bar',
            data: {
                labels: labels,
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

    // Gráfico de Pizza por Categoria
    const ctxCat = document.getElementById('graficoCategorias');
    if (ctxCat) {
        const catLabels = @json($distribuicaoCategorias->pluck('nome'));
        const catValores = @json($distribuicaoCategorias->pluck('total_valor')->map(fn($v) => $v ?? 0));
        const cores = [
            '#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8',
            '#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#6c757d',
            '#343a40', '#adb5bd', '#495057', '#212529'
        ];
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValores,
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
