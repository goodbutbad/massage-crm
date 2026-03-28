@extends('admin.layout')

@section('title', 'Мастер — ' . $master->full_name)

@section('content')

@php
    $weekdayOrder = [1,2,3,4,5,6,0];
    $weekdayNames = [1=>'Пн',2=>'Вт',3=>'Ср',4=>'Чт',5=>'Пт',6=>'Сб',0=>'Вс'];
    $weekdayFull  = [1=>'Понедельник',2=>'Вторник',3=>'Среда',4=>'Четверг',5=>'Пятница',6=>'Суббота',0=>'Воскресенье'];
@endphp

<div class="master-show-wrap">

    <div class="breadcrumbs">
        <a href="{{ route('admin.masters.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i> Мастера
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">{{ $master->full_name }}</span>
    </div>

    {{-- HERO --}}
    <div class="master-hero">
        <div class="hero-bg-pattern"></div>
        <div class="hero-body">
            <div class="hero-avatar-wrap">
                <img src="{{ $master->avatar_url ? Storage::url($master->avatar_url) : asset('images/default-avatar.png') }}"
                     alt="{{ $master->full_name }}" class="hero-avatar">
                <span class="hero-status-dot {{ $master->is_active ?? true ? 'active' : 'inactive' }}"></span>
            </div>
            <div class="hero-info">
                <h1 class="hero-name">{{ $master->full_name }}</h1>
                <div class="hero-meta-row">
                    <span class="hero-meta-item"><i class="bi bi-at"></i> {{ $master->username }}</span>
                    <span class="hero-meta-item"><i class="bi bi-envelope"></i> {{ $master->email }}</span>
                    @if ($master->phone_number)
                        <span class="hero-meta-item"><i class="bi bi-telephone"></i> {{ $master->phone_number }}</span>
                    @endif
                    <span class="hero-meta-item">
                        <i class="bi bi-calendar-check"></i> В системе с {{ $master->created_at->format('d.m.Y') }}
                    </span>
                </div>
                @if ($hasProfile && $profile->experience_years)
                    <div class="hero-exp-badge">
                        <i class="bi bi-award-fill"></i>
                        Опыт: {{ $profile->experience_years }} {{ trans_choice('год|года|лет', $profile->experience_years) }}
                    </div>
                @endif
            </div>
            <div class="hero-actions">
                <a href="{{ route('admin.masters.edit', $master) }}" class="btn-edit-hero">
                    <i class="bi bi-pencil"></i> Редактировать
                </a>
                <form action="{{ route('admin.masters.destroy', $master) }}" method="POST"
                      onsubmit="return confirm('Удалить мастера {{ $master->full_name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-delete-hero"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>

    {{-- WARNING --}}
    @unless ($hasProfile)
        <div class="profile-warning">
            <div class="profile-warning__icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="profile-warning__body">
                <strong>Профиль не заполнен</strong>
                <p>У этого мастера пока нет биографии и опыта работы.</p>
            </div>
            <a href="{{ route('admin.masters.edit', $master) }}" class="profile-warning__btn">
                Заполнить профиль <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    @endunless

    {{-- GRID --}}
    <div class="show-grid">

        <div class="show-col-left">

            {{-- Биография --}}
            <div class="show-card">
                <div class="show-card__header">
                    <div class="show-card__icon"><i class="bi bi-person-lines-fill"></i></div>
                    <h3 class="show-card__title">О мастере</h3>
                </div>
                <div class="show-card__body">
                    @if ($hasProfile && $profile->bio)
                        <p class="bio-text">{{ $profile->bio }}</p>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Биография не добавлена</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Услуги --}}
            <div class="show-card">
                <div class="show-card__header">
                    <div class="show-card__icon"><i class="bi bi-stars"></i></div>
                    <h3 class="show-card__title">Услуги</h3>
                    <span class="show-card__badge">{{ count($services) }}</span>
                </div>
                <div class="show-card__body">
                    @if (count($services) > 0)
                        <div class="services-list">
                            @foreach ($services as $service)
                                <div class="service-row">
                                    <span class="service-row__icon">
                                        <i class="{{ $service->icon ?? 'bi bi-gem' }}"></i>
                                    </span>
                                    <div class="service-row__info">
                                        <span class="service-row__name">{{ $service->name }}</span>
                                        <span class="service-row__sub">
                                            {{ $service->duration }} мин
                                            @if ($service->category) · {{ $service->category->name }} @endif
                                        </span>
                                    </div>
                                    <span class="service-row__price">
                                        {{ number_format($service->price, 0, '.', ' ') }} ₽
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <span>Услуги не прикреплены</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="show-col-right">

            {{-- Расписание --}}
            <div class="show-card">
                <div class="show-card__header">
                    <div class="show-card__icon"><i class="bi bi-calendar-week"></i></div>
                    <h3 class="show-card__title">Расписание</h3>
                </div>
                <div class="show-card__body">
                    @if ($schedule->isNotEmpty())
                        <div class="schedule-detail-list">
                            @foreach ($weekdayOrder as $dayNum)
                                @php $block = $schedule->get($dayNum); @endphp
                                @if ($block)
                                    <div class="schedule-detail-row">
                                        <span class="schedule-detail-day">{{ $weekdayFull[$dayNum] }}</span>
                                        <span class="schedule-detail-times">
                                            <span class="time-chip time-chip--sm">{{ $block['start'] }} – {{ $block['end'] }}</span>
                                        </span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <span>Расписание не задано</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Сводка --}}
            <div class="show-card">
                <div class="show-card__header">
                    <div class="show-card__icon"><i class="bi bi-graph-up"></i></div>
                    <h3 class="show-card__title">Сводка</h3>
                </div>
                <div class="show-card__body">
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-item__value">{{ count($services) }}</span>
                            <span class="stat-item__label">Услуг</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-item__value">{{ $schedule->count() }}</span>
                            <span class="stat-item__label">Рабочих дней</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-item__value">{{ $profile?->experience_years ?? '—' }}</span>
                            <span class="stat-item__label">Лет опыта</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-item__value">{{ $schedule->count() }}</span>
                            <span class="stat-item__label">Дней/нед.</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
<style>
.master-show-wrap { display: flex; flex-direction: column; gap: 1.5rem; animation: fadeInUp .4s ease both; }
@keyframes fadeInUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

.master-hero {
    position: relative; border-radius: 18px; background: var(--card-bg, #fff);
    border: 1px solid var(--border-color, #e5e7eb); overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.06);
}
.hero-bg-pattern {
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 90% -20%, color-mix(in srgb, var(--primary,#6366f1) 10%, transparent) 0%, transparent 70%),
        radial-gradient(ellipse 40% 60% at -10% 110%, color-mix(in srgb, var(--primary,#6366f1) 6%, transparent) 0%, transparent 70%);
    pointer-events: none;
}
.hero-body { position: relative; display: flex; align-items: center; gap: 1.75rem; padding: 2rem; flex-wrap: wrap; }
.hero-avatar-wrap { position: relative; flex-shrink: 0; }
.hero-avatar { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid var(--card-bg,#fff); box-shadow: 0 4px 20px rgba(0,0,0,.14); }
.hero-status-dot { position: absolute; bottom: 6px; right: 6px; width: 14px; height: 14px; border-radius: 50%; border: 2px solid var(--card-bg,#fff); }
.hero-status-dot.active { background: #22c55e; }
.hero-status-dot.inactive { background: #d1d5db; }
.hero-info { flex: 1; min-width: 0; }
.hero-name { font-size: 1.6rem; font-weight: 700; margin: 0 0 .5rem; color: var(--text-primary,#111827); }
.hero-meta-row { display: flex; flex-wrap: wrap; gap: .5rem 1.25rem; margin-bottom: .75rem; }
.hero-meta-item { font-size: .83rem; color: var(--text-muted,#6b7280); display: flex; align-items: center; gap: .3rem; }
.hero-exp-badge { display: inline-flex; align-items: center; gap: .4rem; background: color-mix(in srgb,var(--primary,#6366f1) 10%,transparent); color: var(--primary,#6366f1); border-radius: 99px; padding: .3rem .85rem; font-size: .82rem; font-weight: 600; }
.hero-actions { display: flex; align-items: center; gap: .6rem; margin-left: auto; flex-shrink: 0; }
.btn-edit-hero { display: inline-flex; align-items: center; gap: .4rem; background: var(--primary,#6366f1); color: #fff; border-radius: 10px; padding: .55rem 1.1rem; font-size: .88rem; font-weight: 600; text-decoration: none; transition: opacity .15s, transform .15s; }
.btn-edit-hero:hover { opacity: .88; transform: translateY(-1px); }
.btn-delete-hero { width: 38px; height: 38px; border-radius: 10px; border: 1.5px solid #fecaca; background: #fff5f5; color: #ef4444; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .15s; }
.btn-delete-hero:hover { background: #fee2e2; }

.profile-warning { display: flex; align-items: center; gap: 1rem; background: #fffbeb; border: 1.5px solid #fcd34d; border-radius: 14px; padding: 1.1rem 1.4rem; flex-wrap: wrap; }
.profile-warning__icon { font-size: 1.5rem; color: #f59e0b; flex-shrink: 0; }
.profile-warning__body { flex: 1; min-width: 0; }
.profile-warning__body strong { display: block; font-size: .95rem; color: #92400e; margin-bottom: .2rem; }
.profile-warning__body p { margin: 0; font-size: .83rem; color: #b45309; }
.profile-warning__btn { display: inline-flex; align-items: center; gap: .4rem; background: #f59e0b; color: #fff; border-radius: 9px; padding: .45rem 1rem; font-size: .85rem; font-weight: 600; text-decoration: none; transition: opacity .15s; }
.profile-warning__btn:hover { opacity: .88; }

.show-grid { display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem; align-items: start; }
@media (max-width: 900px) { .show-grid { grid-template-columns: 1fr; } }
.show-col-left, .show-col-right { display: flex; flex-direction: column; gap: 1.5rem; }

.show-card { background: var(--card-bg,#fff); border: 1px solid var(--border-color,#e5e7eb); border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.04); animation: fadeInUp .4s ease both; opacity: 0; animation-fill-mode: forwards; }
.show-card:nth-child(1) { animation-delay: .1s; }
.show-card:nth-child(2) { animation-delay: .18s; }
.show-card:nth-child(3) { animation-delay: .12s; }
.show-card:nth-child(4) { animation-delay: .22s; }
.show-card__header { display: flex; align-items: center; gap: .75rem; padding: 1.1rem 1.4rem; border-bottom: 1px solid var(--border-color,#e5e7eb); background: var(--surface,#fafafa); }
.show-card__icon { width: 34px; height: 34px; border-radius: 9px; background: color-mix(in srgb,var(--primary,#6366f1) 10%,transparent); color: var(--primary,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.show-card__title { margin: 0; font-size: 1rem; font-weight: 700; color: var(--text-primary,#111827); }
.show-card__badge { margin-left: auto; background: var(--primary,#6366f1); color: #fff; border-radius: 99px; padding: .15rem .65rem; font-size: .75rem; font-weight: 700; }
.show-card__body { padding: 1.4rem; }

.bio-text { margin: 0; font-size: .92rem; line-height: 1.7; color: var(--text-secondary,#374151); white-space: pre-line; }
.empty-state { display: flex; flex-direction: column; align-items: center; gap: .6rem; padding: 1.5rem; color: #9ca3af; font-size: .88rem; text-align: center; }
.empty-state i { font-size: 1.8rem; opacity: .5; }

.services-list { display: flex; flex-direction: column; gap: .6rem; }
.service-row { display: flex; align-items: center; gap: .75rem; padding: .65rem .85rem; border-radius: 10px; background: var(--surface,#f9fafb); border: 1px solid var(--border-color,#e5e7eb); transition: border-color .15s; }
.service-row:hover { border-color: var(--primary,#6366f1); }
.service-row__icon { width: 32px; height: 32px; border-radius: 8px; background: color-mix(in srgb,var(--primary,#6366f1) 10%,transparent); color: var(--primary,#6366f1); display: flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
.service-row__info { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.service-row__name { font-weight: 600; font-size: .88rem; }
.service-row__sub  { font-size: .75rem; color: #9ca3af; }
.service-row__price { font-weight: 700; font-size: .9rem; color: var(--primary,#6366f1); white-space: nowrap; }

.week-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: .35rem; margin-bottom: 1.2rem; }
.week-day { border-radius: 10px; padding: .6rem .3rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: .35rem; }
.week-day--work { background: color-mix(in srgb,var(--primary,#6366f1) 8%,transparent); border: 1.5px solid color-mix(in srgb,var(--primary,#6366f1) 25%,transparent); }
.week-day--off  { background: #f9fafb; border: 1.5px solid #e5e7eb; opacity: .6; }
.week-day__label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--text-muted,#6b7280); }
.week-day--work .week-day__label { color: var(--primary,#6366f1); }
.week-day__off-label { font-size: .65rem; color: #d1d5db; }

.schedule-detail-list { display: flex; flex-direction: column; gap: .5rem;  padding-top: 1rem; }
.schedule-detail-row { display: flex; align-items: center; gap: .75rem; }
.schedule-detail-day { font-size: .85rem; font-weight: 600; width: 110px; flex-shrink: 0; color: var(--text-secondary,#374151); }
.schedule-detail-times { display: flex; flex-wrap: wrap; gap: .3rem; }

.time-chip { display: inline-block; background: color-mix(in srgb,var(--primary,#6366f1) 10%,transparent); color: var(--primary,#6366f1); border-radius: 6px; padding: .15rem .45rem; font-size: .72rem; font-weight: 600; white-space: nowrap; }
.time-chip--sm { font-size: .78rem; padding: .18rem .55rem; }

.stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.stat-item { display: flex; flex-direction: column; align-items: center; text-align: center; padding: .9rem; border-radius: 12px; background: var(--surface,#f9fafb); border: 1px solid var(--border-color,#e5e7eb); gap: .2rem; }
.stat-item__value { font-size: 1.6rem; font-weight: 800; color: var(--primary,#6366f1); line-height: 1; }
.stat-item__label { font-size: .75rem; color: #9ca3af; }
</style>
@endpush
