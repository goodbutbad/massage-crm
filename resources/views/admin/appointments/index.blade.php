@extends('admin.layout')

@section('title', 'Управление записями')

@section('content')
<div class="appointments-wrap">

    {{-- Заголовок --}}
    <div class="page-header">
        <div class="header-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="header-content">
            <h1 class="page-title">Записи</h1>
            <p class="page-subtitle">Все бронирования клиентов</p>
        </div>
    </div>

    {{-- Статистика --}}
    <div class="stats-row">
        <div class="stat-pill">
            <span class="stat-pill__value">{{ $stats['total'] }}</span>
            <span class="stat-pill__label">Всего</span>
        </div>
        <div class="stat-pill stat-pill--pending">
            <span class="stat-pill__value">{{ $stats['pending'] }}</span>
            <span class="stat-pill__label">Ожидает</span>
        </div>
            <div class="stat-pill stat-pill--confirmed">
                <span class="stat-pill__value">{{ $stats['confirmed'] }}</span>
                <span class="stat-pill__label">Подтверждено</span>
            </div>
        <div class="stat-pill stat-pill--completed">
            <span class="stat-pill__value">{{ $stats['completed'] }}</span>
            <span class="stat-pill__label">Завершено</span>
        </div>
         <div class="stat-pill stat-pill--missed">
            <span class="stat-pill__value">{{ $stats['missed'] }}</span>
            <span class="stat-pill__label">Пропущено</span>
        </div>
        <div class="stat-pill stat-pill--cancelled">
            <span class="stat-pill__value">{{ $stats['cancelled'] }}</span>
            <span class="stat-pill__label">Отменено</span>
        </div>
    </div>

    {{-- Фильтры --}}
    <form method="GET" action="{{ route('admin.appointments.index') }}" class="filters-bar">
        <div class="filter-search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="filter-input"
                   placeholder="Поиск по нику клиента или мастера…"
                   value="{{ request('search') }}">
        </div>
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Все статусы</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Ожидает</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Завершено</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Отменено</option>
            <option value="missed"    {{ request('status') === 'missed'    ? 'selected' : '' }}>Пропущено</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Подтверждено</option>
        </select>
        <button type="submit" class="filter-btn"><i class="bi bi-funnel"></i> Применить</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.appointments.index') }}" class="filter-reset-btn">
                <i class="bi bi-x-lg"></i> Сбросить
            </a>
        @endif
    </form>

    {{-- Flash --}}
    @if(session('success'))
        <div class="flash-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif

    {{-- Таблица --}}
    <div class="table-card">
        @if($appointments->isEmpty())
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <span>Записей не найдено</span>
            </div>
        @else
            <div class="table-wrap">
                <table class="apt-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Мастер</th>
                            <th>Услуга</th>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Статус</th>
                            <th>Цена услуги</th>
                            <th>Продолжительность услуги</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $index => $apt)
                            <tr>
                                <td class="apt-number">{{ $appointments->firstItem() + $index }}</td>

                                <td>
                                    <div class="apt-user">
                                        <span class="apt-username">{{ $apt->client->username }}</span>
                                        <span class="apt-fullname">{{ $apt->client->full_name }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="apt-user">
                                        <span class="apt-username">{{ $apt->master->username }}</span>
                                        <span class="apt-fullname">{{ $apt->master->full_name }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="apt-service">
                                        <i class="{{ $apt->service->icon ?? 'bi bi-gem' }}"></i>
                                        {{ $apt->service->name }}
                                    </div>
                                </td>

                                <td class="apt-date">
                                    {{ \Carbon\Carbon::parse($apt->date)->locale('ru')->isoFormat('D MMM YYYY') }}
                                </td>

                                <td class="apt-time">{{ substr($apt->time, 0, 5) }}</td>

                                <td>
                                        <span class="status-badge badge-{{ $apt->status }}">{{ $apt->status_label }}</span>
                                </td>

                                <td>{{ number_format($apt->service_price, 0, '.', ' ') }}₽</td>

                                <td>{{ gmdate('H:i', $apt->service_duration * 60) }}</td>

                                <td>
                                    <form action="{{ route('admin.appointments.destroy', $apt) }}"
                                          method="POST"
                                          onsubmit="return confirm('Удалить запись #{{ $apt->id }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-delete" title="Удалить">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Пагинация --}}
            @if($appointments->hasPages())
                <div class="pagination-wrap">
                    {{ $appointments->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
<style>
.appointments-wrap { display: flex; flex-direction: column; gap: 1.25rem; animation: fadeInUp .35s ease both; }
@keyframes fadeInUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }

/* Stats */
.stats-row { display: flex; gap: .75rem; flex-wrap: wrap; }
.stat-pill {
    display: flex; flex-direction: column; align-items: center;
    padding: .65rem 1.25rem; border-radius: 12px;
    background: var(--card-bg); border: 1px solid var(--border-light);
    min-width: 90px;
}
.stat-pill__value { font-size: 1.4rem; font-weight: 800; color: var(--text-dark); line-height: 1; }
.stat-pill__label { font-size: .72rem; color: #9ca3af; margin-top: .2rem; }
.stat-pill--pending   { border-color: #fcd34d; background: #fffbeb; }
.stat-pill--pending   .stat-pill__value { color: #d97706; }
.stat-pill--confirmed { border-color: #93c5fd; background: #eff6ff; }
.stat-pill--confirmed .stat-pill__value { color: #1e40af; }
.stat-pill--completed { border-color: #6ee7b7; background: #f0fdf4; }
.stat-pill--completed .stat-pill__value { color: #059669; }
.stat-pill--cancelled { border-color: #fca5a5; background: #fff5f5; }
.stat-pill--cancelled .stat-pill__value { color: #dc2626; }
.stat-pill--missed    { border-color: #f87171; background: #fee2e2; }
.stat-pill--missed .stat-pill__value { color: #b91c1c; }

/* Filters */
.filters-bar {
    display: flex; align-items: center; gap: .75rem; flex-wrap: wrap;
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 14px; padding: 1rem 1.25rem;
}
.filter-search-wrap { position: relative; flex: 1; min-width: 220px; }
.filter-search-wrap i { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .9rem; }
.filter-input {
    width: 100%; padding: .55rem .75rem .55rem 2.1rem;
    border: 1.5px solid var(--border-light); border-radius: 9px;
    font-size: .88rem; outline: none; transition: border-color .2s;
    background: var(--surface-light);
}
.filter-input:focus { border-color: var(--primary-green); }
.filter-select {
    padding: .55rem .75rem; border: 1.5px solid var(--border-light);
    border-radius: 9px; font-size: .88rem; background: var(--surface-light); outline: none;
}
.filter-btn {
    padding: .55rem 1.1rem; border-radius: 9px; border: none;
    background: var(--primary-green); color: #fff;
    font-size: .88rem; font-weight: 600; cursor: pointer; transition: opacity .15s;
    display: flex; align-items: center; gap: .4rem;
}
.filter-btn:hover { opacity: .88; }
.filter-reset-btn {
    padding: .55rem .9rem; border-radius: 9px;
    border: 1.5px solid var(--border-light);
    font-size: .88rem; color: #6b7280; text-decoration: none;
    display: flex; align-items: center; gap: .4rem; transition: border-color .15s;
}
.filter-reset-btn:hover { border-color: #ef4444; color: #ef4444; }

/* Flash */
.flash-success {
    display: flex; align-items: center; gap: .6rem;
    background: #f0fdf4; border: 1px solid #6ee7b7; border-radius: 10px;
    padding: .75rem 1.1rem; font-size: .88rem; color: #065f46;
}

/* Table card */
.table-card {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 16px; overflow: hidden;
}
.table-wrap { overflow-x: auto; }

.apt-table { width: 100%; border-collapse: collapse; font-size: .88rem; }
.apt-table thead tr { background: var(--surface-light); border-bottom: 1px solid var(--border-light); }
.apt-table th { padding: .85rem 1rem; text-align: left; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #9ca3af; white-space: nowrap; }
.apt-table td { padding: .9rem 1rem; border-bottom: 1px solid var(--border-light); vertical-align: middle; }
.apt-table tbody tr:last-child td { border-bottom: none; }
.apt-table tbody tr:hover { background: var(--surface-light); }

.apt-number { font-size: .78rem; color: #9ca3af; font-weight: 600; }
.apt-user { display: flex; flex-direction: column; gap: .1rem; }
.apt-username { font-weight: 700; font-size: .85rem; color: var(--text-dark ); }
.apt-fullname { font-size: .75rem; color: #9ca3af; }
.apt-service { display: flex; align-items: center; gap: .4rem; font-weight: 500; }
.apt-service i { color: var(--primary-green); }
.apt-date { font-weight: 600; white-space: nowrap; }
.apt-time { font-weight: 700; color: var(--primary-green); white-space: nowrap; }

.status-badge {
    display: inline-flex; align-items: center; padding: .25rem .75rem;
    border-radius: 99px; font-size: .75rem; font-weight: 700; white-space: nowrap;
}
.badge-pending   { background: #fef3c7; color: #d97706; }
.badge-completed { background: #d1fae5; color: #059669; }
.badge-cancelled { background: #fee2e2; color: #dc2626; }
.badge-missed    { background: #fecaca; color: #b91c1c; }
.badge-confirmed { background: #bfdbfe; color: #1e40af; }

.btn-delete {
    background: none; border: 1.5px solid #fecaca; border-radius: 8px;
    color: #ef4444; width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: background .15s; font-size: .85rem;
}
.btn-delete:hover { background: #fee2e2; }

.empty-state { display: flex; flex-direction: column; align-items: center; gap: .75rem; padding: 3rem; color: #9ca3af; }
.empty-state i { font-size: 2rem; opacity: .4; }

.pagination-wrap { padding: 1rem 1.25rem; border-top: 1px solid var(--border-light); }
</style>
@endpush