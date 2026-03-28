@extends('master.layout')

@section('title', 'Мой профиль')

@push('styles')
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
    --transition-quick: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.master-profile-wrap { max-width: 900px; margin: 0 auto; padding: 36px 20px 80px; }

/* ── NAV ──────────────────────────────────────────────────── */
.profile-nav {
    display: flex; gap: 4px;
    background: var(--surface-light); border: 1px solid var(--border-light);
    border-radius: 14px; padding: 6px; margin-bottom: 28px;
}
.profile-nav__link {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 7px;
    padding: 10px 16px; border-radius: 10px; font-size: .88rem; font-weight: 600;
    color: var(--text-muted); text-decoration: none; transition: var(--transition-quick);
}
.profile-nav__link:hover { background: var(--card-bg); color: var(--text-dark); }
.profile-nav__link.active { background: var(--card-bg); color: var(--primary-green); box-shadow: 0 1px 4px rgba(0,0,0,.08); }
.profile-nav__link i { font-size: 1rem; }

/* ── HERO ─────────────────────────────────────────────────── */
.profile-hero {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 20px; overflow: hidden; margin-bottom: 20px;
}
.profile-hero__cover {
    height: 110px;
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
    position: relative;
}
.profile-hero__body {
    padding: 0 28px 28px;
    display: flex; align-items: flex-end; gap: 20px; flex-wrap: wrap;
    position: relative;
}
.profile-hero__avatar-wrap {
    margin-top: -40px; flex-shrink: 0;
}
.profile-hero__avatar {
    width: 88px; height: 88px; border-radius: 50%; object-fit: cover;
    border: 4px solid var(--card-bg); box-shadow: 0 4px 16px rgba(0,0,0,.12);
    display: block;
}
.profile-hero__avatar-initials {
    width: 88px; height: 88px; border-radius: 50%;
    background: var(--primary-green); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; font-weight: 800;
    border: 4px solid var(--card-bg); box-shadow: 0 4px 16px rgba(0,0,0,.12);
    margin-top: -40px; flex-shrink: 0;
}
.profile-hero__info { flex: 1; min-width: 0; padding-top: 12px; }
.profile-hero__name { font-size: 1.4rem; font-weight: 800; color: var(--text-dark); margin: 0 0 4px; }
.profile-hero__meta { display: flex; flex-wrap: wrap; gap: 6px 16px; margin-top: 6px; }
.profile-hero__meta-item { font-size: .82rem; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
.profile-hero__meta-item i { color: var(--primary-green); }

.profile-hero__exp-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--light-green); color: var(--dark-green);
    border-radius: 99px; padding: 4px 12px; font-size: .8rem; font-weight: 700;
    margin-top: 8px;
}

/* ── GRID ─────────────────────────────────────────────────── */
.profile-grid { display: grid; grid-template-columns: 1fr 300px; gap: 18px; }
@media (max-width: 768px) { .profile-grid { grid-template-columns: 1fr; } }

/* ── CARD ─────────────────────────────────────────────────── */
.profile-card {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 16px; overflow: hidden;
}
.profile-card__header {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 20px; border-bottom: 1px solid var(--border-light);
    background: var(--surface-light);
}
.profile-card__header-icon {
    width: 32px; height: 32px; border-radius: 8px;
    background: var(--light-green); color: var(--primary-green);
    display: flex; align-items: center; justify-content: center; font-size: .95rem;
}
.profile-card__title { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin: 0; }
.profile-card__body { padding: 20px; }

/* Bio */
.bio-text { font-size: .9rem; line-height: 1.75; color: var(--text-muted); margin: 0; white-space: pre-line; }
.bio-empty { text-align: center; padding: 20px; color: var(--text-muted); font-size: .88rem; }
.bio-empty i { display: block; font-size: 1.6rem; margin-bottom: 8px; opacity: .35; }

/* Services */
.services-list { display: flex; flex-direction: column; gap: 8px; }
.service-row {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 10px;
    background: var(--surface-light); border: 1px solid var(--border-light);
}
.service-row__icon {
    width: 30px; height: 30px; border-radius: 7px;
    background: var(--light-green); color: var(--primary-green);
    display: flex; align-items: center; justify-content: center; font-size: .85rem; flex-shrink: 0;
}
.service-row__info { flex: 1; min-width: 0; }
.service-row__name { font-size: .85rem; font-weight: 600; color: var(--text-dark); }
.service-row__cat  { font-size: .73rem; color: var(--text-muted); }
.service-row__price { font-size: .85rem; font-weight: 700; color: var(--primary-green); white-space: nowrap; }

.services-empty { text-align: center; padding: 20px; color: var(--text-muted); font-size: .85rem; }

/* Stats */
.stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.stat-pill {
    background: var(--surface-light); border: 1px solid var(--border-light);
    border-radius: 12px; padding: 14px; text-align: center;
}
.stat-pill__value { display: block; font-size: 1.4rem; font-weight: 800; color: var(--primary-green); line-height: 1; }
.stat-pill__label { display: block; font-size: .72rem; color: var(--text-muted); margin-top: 4px; }
</style>
@endpush

@section('content')
<div class="master-profile-wrap">

    {{-- Навигация --}}
    <nav class="profile-nav">
        <a href="{{ route('master.profile.index') }}" class="profile-nav__link active">
            <i class="bi bi-person-circle"></i> Мой профиль
        </a>
        <a href="{{ route('master.appointments') }}" class="profile-nav__link">
            <i class="bi bi-calendar-check"></i> Записи
        </a>
        <a href="{{ route('master.profile.settings') }}" class="profile-nav__link">
            <i class="bi bi-gear"></i> Настройки
        </a>
    </nav>

    {{-- Hero --}}
    <div class="profile-hero">
        <div class="profile-hero__cover"></div>
        <div class="profile-hero__body">
            @if($master->avatar_url)
                <img src="{{ Storage::url($master->avatar_url) }}"
                     alt="{{ $master->full_name }}"
                     class="profile-hero__avatar">
            @else
                <div class="profile-hero__avatar-initials">{{ $master->initials }}</div>
            @endif
            <div class="profile-hero__info">
                <h1 class="profile-hero__name">{{ $master->full_name }}</h1>
                @if($master->masterProfile?->experience_years)
                    <div class="profile-hero__exp-badge">
                        <i class="bi bi-award-fill"></i>
                        Опыт {{ $master->masterProfile->experience_years }} {{ trans_choice('год|года|лет', $master->masterProfile->experience_years) }}
                    </div>
                @endif
                <div class="profile-hero__meta">
                    <span class="profile-hero__meta-item"><i class="bi bi-at"></i>{{ $master->username }}</span>
                    <span class="profile-hero__meta-item"><i class="bi bi-envelope"></i>{{ $master->email }}</span>
                    @if($master->phone_number)
                        <span class="profile-hero__meta-item"><i class="bi bi-telephone"></i>{{ $master->phone_number }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Сетка --}}
    <div class="profile-grid">

        {{-- Левая — биография --}}
        <div>
            <div class="profile-card" style="margin-bottom: 18px;">
                <div class="profile-card__header">
                    <div class="profile-card__header-icon"><i class="bi bi-person-lines-fill"></i></div>
                    <h3 class="profile-card__title">О себе</h3>
                </div>
                <div class="profile-card__body">
                    @if($master->masterProfile?->bio)
                        <p class="bio-text">{{ $master->masterProfile->bio }}</p>
                    @else
                        <div class="bio-empty">
                            <i class="bi bi-file-earmark-text"></i>
                            Биография не добавлена. Обратитесь к администратору.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Услуги --}}
            <div class="profile-card">
                <div class="profile-card__header">
                    <div class="profile-card__header-icon"><i class="bi bi-stars"></i></div>
                    <h3 class="profile-card__title">Мои услуги</h3>
                </div>
                <div class="profile-card__body">
                    @if($master->services->isNotEmpty())
                        <div class="services-list">
                            @foreach($master->services as $service)
                                <div class="service-row">
                                    <div class="service-row__icon">
                                        <i class="{{ $service->icon ?? 'bi bi-gem' }}"></i>
                                    </div>
                                    <div class="service-row__info">
                                        <div class="service-row__name">{{ $service->name }}</div>
                                        <div class="service-row__cat">
                                            {{ $service->duration }} мин
                                            @if($service->category) · {{ $service->category->name }} @endif
                                        </div>
                                    </div>
                                    <span class="service-row__price">{{ number_format($service->price, 0, '.', ' ') }} ₽</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="services-empty">
                            <i class="bi bi-journal-x" style="font-size:1.5rem; display:block; margin-bottom:8px; opacity:.35;"></i>
                            Услуги не назначены
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Правая — статистика --}}
        <div>
            <div class="profile-card">
                <div class="profile-card__header">
                    <div class="profile-card__header-icon"><i class="bi bi-graph-up"></i></div>
                    <h3 class="profile-card__title">Статистика</h3>
                </div>
                <div class="profile-card__body">
                    <div class="stats-grid">
                        <div class="stat-pill">
                            <span class="stat-pill__value">{{ $master->services->count() }}</span>
                            <span class="stat-pill__label">Услуг</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill__value">
                                {{ $master->masterAppointments()->where('status', 'completed')->count() }}
                            </span>
                            <span class="stat-pill__label">Завершено</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill__value">
                                {{ $master->masterAppointments()->whereIn('status', ['pending', 'confirmed'])->count() }}
                            </span>
                            <span class="stat-pill__label">Предстоит</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-pill__value">
                                {{ $master->masterProfile?->experience_years ?? '—' }}
                            </span>
                            <span class="stat-pill__label">Лет опыта</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection