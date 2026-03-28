@extends('admin.layout')

@section('title', 'Доходы')

@section('content')
<div class="income-wrap">

    {{-- Заголовок --}}
    <div class="page-header">
        <div class="header-icon"><i class="bi bi-cash-stack"></i></div>
        <div class="header-content">
            <h1 class="page-title">Доходы</h1>
            <p class="page-subtitle">Финансовая статистика на основе завершённых сеансов</p>
        </div>
    </div>

    {{-- Фильтр периода + экспорт --}}
    <div class="toolbar">
        <div class="period-tabs">
            <a href="{{ route('admin.incomes.index', ['period' => 'week']) }}"
               class="period-tab {{ $period === 'week' ? 'active' : '' }}">
                Неделя
            </a>
            <a href="{{ route('admin.incomes.index', ['period' => 'month']) }}"
               class="period-tab {{ $period === 'month' ? 'active' : '' }}">
                Месяц
            </a>
            <a href="{{ route('admin.incomes.index', ['period' => 'year']) }}"
               class="period-tab {{ $period === 'year' ? 'active' : '' }}">
                Год
            </a>
        </div>
        <span class="period-label">
            {{ $from->locale('ru')->isoFormat('D MMM') }} — {{ $to->locale('ru')->isoFormat('D MMM YYYY') }}
        </span>
        <a href="{{ route('admin.incomes.export', ['period' => $period]) }}" class="btn-export">
            <i class="bi bi-file-earmark-excel"></i> Скачать Excel
        </a>
    </div>

    {{-- Карточки статистики --}}
    <div class="stats-cards">
        <div class="stat-card stat-card--green">
            <div class="stat-card__icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-card__body">
                <span class="stat-card__value">{{ number_format($stats['total'], 0, '.', ' ') }} ₽</span>
                <span class="stat-card__label">Общий доход</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-card__body">
                <span class="stat-card__value">{{ $stats['count'] }}</span>
                <span class="stat-card__label">Завершённых сеансов</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon"><i class="bi bi-graph-up"></i></div>
            <div class="stat-card__body">
                <span class="stat-card__value">{{ number_format($stats['avg'], 0, '.', ' ') }} ₽</span>
                <span class="stat-card__label">Средний чек</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon"><i class="bi bi-cash"></i></div>
            <div class="stat-card__body">
                <span class="stat-card__value">{{ number_format($stats['cash'], 0, '.', ' ') }} ₽</span>
                <span class="stat-card__label">Наличными</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon"><i class="bi bi-phone"></i></div>
            <div class="stat-card__body">
                <span class="stat-card__value">{{ number_format($stats['transfer'], 0, '.', ' ') }} ₽</span>
                <span class="stat-card__label">Переводом</span>
            </div>
        </div>
    </div>

    {{-- Графики --}}
    <div class="charts-row">
        {{-- График доходов по дням --}}
        <div class="chart-card chart-card--wide">
            <div class="chart-card__header">
                <span class="chart-card__title">Доходы по дням</span>
            </div>
            <canvas id="incomeChart" height="100"></canvas>
        </div>

        {{-- Круговая: наличные vs перевод --}}
        <div class="chart-card">
            <div class="chart-card__header">
                <span class="chart-card__title">Способы оплаты</span>
            </div>
            <canvas id="paymentChart"></canvas>
        </div>
    </div>

    {{-- Таблица --}}
    <div class="table-card">
        <div class="table-card__header">
            <span class="table-card__title">Детализация</span>
            <span class="table-count">{{ $reports->count() }} записей</span>
        </div>

        @if($reports->isEmpty())
            <div class="empty-state">
                <i class="bi bi-receipt"></i>
                <span>За этот период нет завершённых сеансов</span>
            </div>
        @else
            <div class="table-wrap">
                <table class="income-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Клиент</th>
                            <th>Мастер</th>
                            <th>Услуга</th>
                            <th>Оплата</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                            <tr>
                                <td class="td-date">
                                    {{ \Carbon\Carbon::parse($report->created_at)->locale('ru')->isoFormat('D MMM, HH:mm') }}
                                </td>
                                <td>{{ $report->appointment->client->full_name ?? '—' }}</td>
                                <td>{{ $report->appointment->master->full_name ?? '—' }}</td>
                                <td>
                                    <span class="service-name">{{ $report->appointment->service->name ?? '—' }}</span>
                                </td>
                                <td>
                                    <span class="payment-badge payment-badge--{{ $report->payment_type }}">
                                        {{ $report->payment_type === 'cash' ? 'Наличные' : 'Перевод' }}
                                    </span>
                                </td>
                                <td class="td-amount">{{ number_format($report->amount, 0, '.', ' ') }} ₽</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="font-weight:700; text-align:right; padding: 12px 14px;">Итого:</td>
                            <td class="td-amount" style="font-weight:800; color: var(--primary-green);">
                                {{ number_format($stats['total'], 0, '.', ' ') }} ₽
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
<style>
:root {
    --primary-green: #10B981;
    --light-green: #ECFDF5;
    --dark-green: #047857;
    --text-dark: #1f2937;
    --text-muted: #6b7280;
    --surface-light: #F9FAFB;
    --border-light: #E5E7EB;
    --card-bg: #ffffff;
}

.income-wrap { display: flex; flex-direction: column; gap: 20px; }

/* Toolbar */
.toolbar {
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 14px; padding: 14px 18px;
}
.period-tabs { display: flex; gap: 4px; }
.period-tab {
    padding: 6px 16px; border-radius: 8px; font-size: .85rem; font-weight: 600;
    color: var(--text-muted); text-decoration: none; transition: all .2s;
    border: 1.5px solid transparent;
}
.period-tab:hover { background: var(--surface-light); }
.period-tab.active { background: var(--light-green); color: var(--dark-green); border-color: var(--primary-green); }
.period-label { font-size: .83rem; color: var(--text-muted); margin-left: 4px; }
.btn-export {
    margin-left: auto; display: inline-flex; align-items: center; gap: 6px;
    background: #16a34a; color: #fff; border-radius: 9px; padding: 8px 16px;
    font-size: .85rem; font-weight: 700; text-decoration: none; transition: opacity .2s;
}
.btn-export:hover { opacity: .88; }

/* Stats cards */
.stats-cards { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }
@media (max-width: 1100px) { .stats-cards { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 640px)  { .stats-cards { grid-template-columns: repeat(2, 1fr); } }

.stat-card {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 14px; padding: 18px;
    display: flex; align-items: center; gap: 14px;
}
.stat-card--green { border-color: var(--primary-green); background: var(--light-green); }
.stat-card__icon { font-size: 1.4rem; color: var(--primary-green); }
.stat-card__body { display: flex; flex-direction: column; }
.stat-card__value { font-size: 1.2rem; font-weight: 800; color: var(--text-dark); line-height: 1; }
.stat-card__label { font-size: .72rem; color: var(--text-muted); margin-top: 3px; }

/* Charts */
.charts-row { display: grid; grid-template-columns: 1fr 280px; gap: 16px; }
@media (max-width: 900px) { .charts-row { grid-template-columns: 1fr; } }

.chart-card {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 14px; padding: 20px;
}
.chart-card__header { margin-bottom: 16px; }
.chart-card__title { font-size: .95rem; font-weight: 700; color: var(--text-dark); }

/* Table */
.table-card { background: var(--card-bg); border: 1px solid var(--border-light); border-radius: 14px; overflow: hidden; }
.table-card__header { display: flex; align-items: center; justify-content: space-between; padding: 16px 18px; border-bottom: 1px solid var(--border-light); }
.table-card__title { font-size: .95rem; font-weight: 700; color: var(--text-dark); }
.table-count { font-size: .8rem; color: var(--text-muted); }
.table-wrap { overflow-x: auto; }

.income-table { width: 100%; border-collapse: collapse; font-size: .87rem; }
.income-table th { padding: 10px 14px; background: var(--surface-light); text-align: left; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--text-muted); border-bottom: 1px solid var(--border-light); }
.income-table td { padding: 11px 14px; border-bottom: 1px solid var(--border-light); color: var(--text-muted); vertical-align: middle; }
.income-table tbody tr:hover { background: var(--surface-light); }
.income-table tfoot td { border-bottom: none; background: var(--surface-light); }

.td-date { white-space: nowrap; }
.td-amount { font-weight: 700; color: var(--text-dark); white-space: nowrap; }
.service-name { font-weight: 500; color: var(--text-dark); }

.payment-badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: .75rem; font-weight: 700; }
.payment-badge--cash     { background: #D1FAE5; color: #065F46; }
.payment-badge--transfer { background: #DBEAFE; color: #1E40AF; }

.empty-state { display: flex; flex-direction: column; align-items: center; gap: .75rem; padding: 3rem; color: var(--text-muted); }
.empty-state i { font-size: 2rem; opacity: .4; }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const chartLabels = @json($chartData->keys());
const chartValues = @json($chartData->values());
const cashTotal    = {{ $stats['cash'] }};
const transferTotal = {{ $stats['transfer'] }};

// График по дням
new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Доход (₽)',
            data: chartValues,
            backgroundColor: 'rgba(16,185,129,.25)',
            borderColor: '#10B981',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => `${ctx.parsed.y.toLocaleString('ru')} ₽`
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => v.toLocaleString('ru') + ' ₽' },
                grid: { color: 'rgba(0,0,0,.05)' }
            },
            x: { grid: { display: false } }
        }
    }
});

// Круговая диаграмма
new Chart(document.getElementById('paymentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Наличные', 'Перевод'],
        datasets: [{
            data: [cashTotal, transferTotal],
            backgroundColor: ['#10B981', '#6366f1'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.parsed.toLocaleString('ru')} ₽`
                }
            }
        }
    }
});
</script>
@endpush