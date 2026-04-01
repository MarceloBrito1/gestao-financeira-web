/* ===== Chart.js Helper ===== */

const COLORS = {
  income: '#16a34a',
  expense: '#dc2626',
  balance: '#2563eb',
  incomeAlpha: 'rgba(22, 163, 74, 0.15)',
  expenseAlpha: 'rgba(220, 38, 38, 0.15)',
  balanceAlpha: 'rgba(37, 99, 235, 0.12)',
  palette: [
    '#2563eb', '#7c3aed', '#db2777', '#dc2626',
    '#ea580c', '#ca8a04', '#16a34a', '#0891b2',
    '#4f46e5', '#9333ea',
  ],
};

Chart.defaults.font.family = "'Segoe UI', system-ui, sans-serif";
Chart.defaults.plugins.legend.labels.boxWidth = 12;
Chart.defaults.plugins.legend.labels.padding = 16;

/** Format a numeric value as BRL currency string. */
function formatBRL(value) {
  return 'R$ ' + Number(value).toLocaleString('pt-BR', { minimumFractionDigits: 2 });
}

/** Reusable BRL currency tooltip label callback for Chart.js. */
function brlTooltipLabel(ctx) {
  return ' ' + formatBRL(ctx.parsed);
}

/**
 * Fetch chart data from the API.
 * @returns {Promise<{monthly: Array, categories: Array, recent_transactions: Array}>}
 */
async function fetchChartData() {
  const response = await fetch('/api/chart-data');
  if (!response.ok) throw new Error('Failed to fetch chart data');
  return response.json();
}

/**
 * Initialize dashboard charts: cashflow line chart + donut chart.
 * @param {{ monthly: Array, categories: Array }} data
 */
function initDashboardCharts(data) {
  const monthly = data.monthly || [];
  const labels = monthly.map(m => m.month);
  const incomes = monthly.map(m => m.income);
  const expenses = monthly.map(m => m.expense);

  // Cashflow Line Chart
  const cashflowCtx = document.getElementById('cashflowChart');
  if (cashflowCtx) {
    new Chart(cashflowCtx, {
      type: 'line',
      data: {
        labels,
        datasets: [
          {
            label: 'Receitas',
            data: incomes,
            borderColor: COLORS.income,
            backgroundColor: COLORS.incomeAlpha,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6,
          },
          {
            label: 'Despesas',
            data: expenses,
            borderColor: COLORS.expense,
            backgroundColor: COLORS.expenseAlpha,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' } },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { callback: v => formatBRL(v) },
            grid: { color: 'rgba(0,0,0,0.05)' },
          },
          x: { grid: { display: false } },
        },
      },
    });
  }

  // Donut Chart
  const donutCtx = document.getElementById('donutChart');
  if (donutCtx) {
    const totalIncome = incomes.reduce((a, b) => a + b, 0);
    const totalExpense = expenses.reduce((a, b) => a + b, 0);
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Receitas', 'Despesas'],
        datasets: [{
          data: [totalIncome, totalExpense],
          backgroundColor: [COLORS.income, COLORS.expense],
          borderWidth: 0,
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: brlTooltipLabel,
            },
          },
        },
        cutout: '65%',
      },
    });
  }
}

/**
 * Initialize report charts: bar, balance line, pie.
 * @param {{ monthly: Array, categories: Array }} data
 * @returns {object} chart instances
 */
function initReportCharts(data) {
  const monthly = data.monthly || [];
  const categories = data.categories || [];
  const labels = monthly.map(m => m.month);
  const incomes = monthly.map(m => m.income);
  const expenses = monthly.map(m => m.expense);

  // Cumulative balance
  let running = 0;
  const balanceSeries = monthly.map(m => {
    running += m.income - m.expense;
    return parseFloat(running.toFixed(2));
  });

  const charts = {};

  // Bar Chart
  const barCtx = document.getElementById('barChart');
  if (barCtx) {
    charts.bar = new Chart(barCtx, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          {
            label: 'Receitas',
            data: incomes,
            backgroundColor: COLORS.income,
            borderRadius: 4,
          },
          {
            label: 'Despesas',
            data: expenses,
            backgroundColor: COLORS.expense,
            borderRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' } },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { callback: v => formatBRL(v) },
            grid: { color: 'rgba(0,0,0,0.05)' },
          },
          x: { grid: { display: false } },
        },
      },
    });
  }

  // Balance Line Chart
  const balanceCtx = document.getElementById('balanceChart');
  if (balanceCtx) {
    charts.balance = new Chart(balanceCtx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Saldo Acumulado',
          data: balanceSeries,
          borderColor: COLORS.balance,
          backgroundColor: COLORS.balanceAlpha,
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointHoverRadius: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
          y: {
          ticks: { callback: v => formatBRL(v) },
            grid: { color: 'rgba(0,0,0,0.05)' },
          },
          x: { grid: { display: false } },
        },
      },
    });
  }

  // Pie Chart (top categories)
  const pieCtx = document.getElementById('pieChart');
  if (pieCtx) {
    charts.pie = new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: categories.map(c => c.label),
        datasets: [{
          data: categories.map(c => c.value),
          backgroundColor: COLORS.palette,
          borderWidth: 0,
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom', labels: { font: { size: 11 } } },
          tooltip: {
            callbacks: {
              label: brlTooltipLabel,
            },
          },
        },
      },
    });
  }

  return charts;
}
