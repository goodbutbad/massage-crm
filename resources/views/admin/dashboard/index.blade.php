@extends('admin.layout')

@section('title', 'Дашборд')

@section('content')
<div class="dashboard-container">

    {{-- Приветствие --}}
    <div class="welcome-section">
        <div class="welcome-content">
            <h1 class="welcome-title">
                Добро пожаловать, {{ Auth::user()->first_name }}! 👋
            </h1>
            <p class="welcome-date">{{ now()->locale('ru')->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
        <button class="btn-refresh" onclick="window.location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Обновить
        </button>
    </div>

    {{-- KPI --}}
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon" style="background:#ECFDF5">
                <i class="bi bi-people-fill" style="color:#10B981"></i>
            </div>
            <div class="metric-content">
                <span class="metric-label">Клиентов</span>
                <span class="metric-value">{{ $stats['clients'] }}</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background:#FCE7F3">
                <i class="bi bi-person-workspace" style="color:#DB2777"></i>
            </div>
            <div class="metric-content">
                <span class="metric-label">Мастеров</span>
                <span class="metric-value">{{ $stats['masters'] }}</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background:#E0F2FE">
                <i class="bi bi-calendar-day" style="color:#0284C7"></i>
            </div>
            <div class="metric-content">
                <span class="metric-label">Записей сегодня</span>
                <span class="metric-value">{{ $stats['appointments_today'] }}</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background:#FEF3C7">
                <i class="bi bi-calendar-month" style="color:#D97706"></i>
            </div>
            <div class="metric-content">
                <span class="metric-label">Записей за месяц</span>
                <span class="metric-value">{{ $stats['appointments_month'] }}</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background:#D1FAE5">
                <i class="bi bi-cash-stack" style="color:#047857"></i>
            </div>
            <div class="metric-content">
                <span class="metric-label">Доход за месяц</span>
                <span class="metric-value">{{ number_format($stats['income_month'], 0, '.', ' ') }} ₽</span>
            </div>
        </div>
    </div>

    {{-- Графики ряд 1 --}}
    <div class="charts-row">

        {{-- Доход по дням --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-bar-chart-steps"></i>
                    <h3>Доход по дням</h3>
                </div>
                <span class="chart-badge">{{ now()->locale('ru')->isoFormat('MMMM') }}</span>
            </div>
            <div class="chart-body">
                <canvas id="incomeChart" height="90"></canvas>
            </div>
        </div>

        {{-- Популярные услуги --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-pie-chart"></i>
                    <h3>Популярные услуги</h3>
                </div>
                <span class="chart-badge">завершённые</span>
            </div>
            <div class="chart-body">
                @if($topServices->isEmpty())
                    <div class="empty-chart">
                        <i class="bi bi-bar-chart"></i>
                        <span>Данных пока нет</span>
                    </div>
                @else
                    <canvas id="servicesChart" height="90"></canvas>
                @endif
            </div>
        </div>
    </div>

    {{-- Графики ряд 2 --}}
    <div class="charts-row">

        {{-- Последние записи --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-clock-history"></i>
                    <h3>Последние записи</h3>
                </div>
                <a href="{{ route('admin.appointments.index') }}" class="chart-link">
                    Все записи <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="chart-body">
                @if($recentAppointments->isEmpty())
                    <div class="empty-chart">
                        <i class="bi bi-calendar-x"></i>
                        <span>Записей нет</span>
                    </div>
                @else
                    <div class="recent-appointments">
                        @foreach($recentAppointments as $apt)
                            <div class="appointment-row">
                                <div class="appointment-time">
                                    <span class="time-badge">{{ substr($apt->time, 0, 5) }}</span>
                                </div>
                                <div class="appointment-info">
                                    <div class="appointment-client">
                                        <span class="client-name">{{ $apt->client->full_name }}</span>
                                        <span class="appointment-service">{{ $apt->service->name }}</span>
                                    </div>
                                    <div class="appointment-master">
                                        <i class="bi bi-person-badge"></i>
                                        {{ $apt->master->full_name }}
                                    </div>
                                </div>
                                <div class="appointment-status">
                                    <span class="status-badge status-{{ $apt->status }}">
                                        {{ $apt->status_label }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Активность мастеров сегодня --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-person-lines-fill"></i>
                    <h3>Активность мастеров</h3>
                </div>
                <span class="chart-badge">сегодня</span>
            </div>
            <div class="chart-body">
                @if($mastersActivity->isEmpty())
                    <div class="empty-chart">
                        <i class="bi bi-person-x"></i>
                        <span>Мастеров нет</span>
                    </div>
                @else
                    <div class="masters-list">
                        @foreach($mastersActivity as $master)
                            <div class="master-row">
                                <div class="master-row__avatar">
                                    @if($master->avatar_url)
                                        <img src="{{ Storage::url($master->avatar_url) }}"
                                             alt="{{ $master->full_name }}">
                                    @else
                                        <span>{{ $master->initials }}</span>
                                    @endif
                                </div>
                                <div class="master-row__info">
                                    <div class="master-row__name">{{ $master->full_name }}</div>
                                    <div class="master-row__stats">
                                        {{ $master->today_count }} сегодня
                                        · {{ $master->completed_total }} всего
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill"
                                             style="width: {{ min(($master->today_count / 10) * 100, 100) }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="master-row__count">
                                    {{ $master->today_count }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection

@push('styles')
<style>
.dashboard-container { max-width: 1600px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }

/* Welcome */
.welcome-section {
    display: flex; justify-content: space-between; align-items: center;
    background: var(--card-bg, #fff); padding: 24px 28px;
    border-radius: 18px; border: 1px solid var(--border-light, #E5E7EB);
}
.welcome-title { font-size: 1.7rem; font-weight: 700; color: var(--text-dark, #1f2937); margin: 0 0 4px; }
.welcome-date  { color: var(--text-muted, #6b7280); font-size: .9rem; margin: 0; text-transform: capitalize; }
.btn-refresh {
    padding: 9px 18px; background: var(--surface-light, #F9FAFB);
    border: 1px solid var(--border-light, #E5E7EB); border-radius: 10px;
    color: var(--text-muted, #6b7280); font-size: .88rem;
    display: flex; align-items: center; gap: 7px; cursor: pointer; transition: all .2s;
}
.btn-refresh:hover { background: var(--light-green, #ECFDF5); border-color: var(--primary-green, #10B981); color: var(--primary-green, #10B981); }

/* Metrics */
.metrics-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
@media (max-width: 1200px) { .metrics-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 640px)  { .metrics-grid { grid-template-columns: repeat(2, 1fr); } }

.metric-card {
    background: var(--card-bg, #fff); border: 1px solid var(--border-light, #E5E7EB);
    border-radius: 14px; padding: 18px;
    display: flex; align-items: center; gap: 14px; transition: all .2s;
}
.metric-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.06); border-color: var(--primary-green, #10B981); }
.metric-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
.metric-content { display: flex; flex-direction: column; }
.metric-label { font-size: .78rem; color: var(--text-muted, #6b7280); margin-bottom: 2px; }
.metric-value { font-size: 1.35rem; font-weight: 800; color: var(--text-dark, #1f2937); line-height: 1.1; }

/* Charts */
.charts-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
@media (max-width: 1000px) { .charts-row { grid-template-columns: 1fr; } }

.chart-card {
    background: var(--card-bg, #fff); border: 1px solid var(--border-light, #E5E7EB);
    border-radius: 16px; padding: 20px;
}
.chart-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border-light, #E5E7EB);
}
.chart-title { display: flex; align-items: center; gap: 10px; }
.chart-title i {
    font-size: 1.1rem; color: var(--primary-green, #10B981);
    background: var(--light-green, #ECFDF5); padding: 8px; border-radius: 9px;
}
.chart-title h3 { font-size: 1rem; font-weight: 700; color: var(--text-dark, #1f2937); margin: 0; }
.chart-badge { padding: 4px 12px; background: var(--light-green, #ECFDF5); color: var(--dark-green, #047857); border-radius: 99px; font-size: .75rem; font-weight: 600; }
.chart-link { color: var(--primary-green, #10B981); text-decoration: none; font-size: .85rem; display: flex; align-items: center; gap: 4px; }
.chart-link:hover { text-decoration: underline; }
.chart-body { min-height: 220px; display: flex; flex-direction: column; justify-content: center; }

.empty-chart { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 32px; color: var(--text-muted, #6b7280); font-size: .88rem; }
.empty-chart i { font-size: 2rem; opacity: .3; }

/* Recent appointments */
.recent-appointments { display: flex; flex-direction: column; gap: 8px; }
.appointment-row { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 10px; transition: background .15s; }
.appointment-row:hover { background: var(--surface-light, #F9FAFB); }
.time-badge { padding: 3px 10px; background: var(--surface-light, #F9FAFB); border: 1px solid var(--border-light, #E5E7EB); border-radius: 99px; font-size: .78rem; font-weight: 600; white-space: nowrap; }
.appointment-info { flex: 1; min-width: 0; }
.appointment-client { display: flex; align-items: center; gap: 8px; margin-bottom: 2px; flex-wrap: wrap; }
.client-name { font-weight: 700; font-size: .88rem; color: var(--text-dark, #1f2937); }
.appointment-service { font-size: .78rem; color: var(--text-muted, #6b7280); }
.appointment-master { font-size: .78rem; color: var(--text-muted, #6b7280); display: flex; align-items: center; gap: 4px; }
.appointment-master i { color: var(--primary-green, #10B981); }

.status-badge { padding: 3px 10px; border-radius: 99px; font-size: .73rem; font-weight: 700; white-space: nowrap; }
.status-pending   { background: #FEF3C7; color: #D97706; }
.status-confirmed { background: var(--light-green, #ECFDF5); color: var(--dark-green, #047857); }
.status-completed { background: #DBEAFE; color: #1D4ED8; }
.status-cancelled { background: #F3F4F6; color: #6B7280; }
.status-missed    { background: #FEE2E2; color: #DC2626; }

/* Masters activity */
.masters-list { display: flex; flex-direction: column; gap: 12px; }
.master-row { display: flex; align-items: center; gap: 12px; }
.master-row__avatar {
    width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;
    background: var(--light-green, #ECFDF5); color: var(--primary-green, #10B981);
    display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem; overflow: hidden;
}
.master-row__avatar img { width: 100%; height: 100%; object-fit: cover; }
.master-row__info { flex: 1; min-width: 0; }
.master-row__name { font-weight: 700; font-size: .88rem; color: var(--text-dark, #1f2937); margin-bottom: 2px; }
.master-row__stats { font-size: .75rem; color: var(--text-muted, #6b7280); margin-bottom: 5px; }
.progress-bar-bg { width: 100%; height: 5px; background: var(--surface-light, #F9FAFB); border-radius: 99px; }
.progress-bar-fill { height: 100%; background: var(--primary-green, #10B981); border-radius: 99px; transition: width .4s; }
.master-row__count { font-size: 1.1rem; font-weight: 800; color: var(--primary-green, #10B981); flex-shrink: 0; }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
// ── Доход по дням ─────────────────────────────────────────
const incomeData = @json($incomeByDay);
const incomeLabels = Object.keys(incomeData).map(d => d.slice(5)); // MM-DD
const incomeValues = Object.values(incomeData);

new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: {
        labels: incomeLabels,
        datasets: [{
            label: 'Доход ₽',
            data: incomeValues,
            backgroundColor: 'rgba(16,185,129,.25)',
            borderColor: '#10B981',
            borderWidth: 2,
            borderRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => `${ctx.parsed.y.toLocaleString('ru')} ₽` } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => v.toLocaleString('ru') }, grid: { color: 'rgba(0,0,0,.04)' } },
            x: { grid: { display: false } }
        }
    }
});

// ── Популярные услуги ─────────────────────────────────────
@if($topServices->isNotEmpty())
const serviceLabels = @json($topServices->pluck('name'));
const serviceValues = @json($topServices->pluck('bookings_count'));
const serviceColors = ['#10B981','#F59E0B','#6366f1','#EC4899','#3B82F6'];

new Chart(document.getElementById('servicesChart'), {
    type: 'doughnut',
    data: {
        labels: serviceLabels,
        datasets: [{
            data: serviceValues,
            backgroundColor: serviceColors,
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '60%',
        plugins: {
            legend: { position: 'right', labels: { font: { size: 11 }, boxWidth: 12 } },
            tooltip: { callbacks: { label: ctx => ` ${ctx.parsed} записей` } }
        }
    }
});
@endif
</script>
@endpush