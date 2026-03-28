@extends('master.layout')

@section('title', 'Записи')

@push('styles')
<style>
:root {
    --primary-green: #10B981;
    --light-green: #ECFDF5;
    --dark-green: #047857;
    --text-secondary: #6B7280;
    --surface-white: #FFFFFF;
    --surface-light: #F9FAFB;
    --border-light: #E5E7EB;
    --card-bg: #ffffff;
    --error-red: #EF4444;
    --error-bg: #FEF2F2;
    --success-green: #10B981;
    --success-bg: #ECFDF5;
    --text-dark: #1f2937;
    --text-muted: #6b7280;
    --transition-base: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-smooth: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-quick: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.master-dashboard { padding: 36px 0 80px; }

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

/* ── HERO ─────────────────────────────────────────────────── */
.dashboard-hero {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 18px; overflow: hidden; margin-bottom: 28px;
}
.dashboard-hero__cover {
    height: 80px;
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
}
.dashboard-hero__body {
    display: flex; align-items: flex-end; gap: 18px;
    padding: 0 24px 20px; flex-wrap: wrap;
}
.dashboard-hero__avatar-wrap { margin-top: -32px; flex-shrink: 0; }
.dashboard-hero__avatar {
    width: 72px; height: 72px; border-radius: 50%; object-fit: cover;
    border: 3px solid var(--card-bg); box-shadow: 0 4px 14px rgba(0,0,0,.12); display: block;
}
.dashboard-hero__info { flex: 1; padding-top: 10px; }
.dashboard-hero__name { font-size: 1.4rem; font-weight: 800; color: var(--text-dark); margin: 0 0 3px; }
.dashboard-hero__sub  { font-size: .83rem; color: var(--text-muted); margin: 0; }

/* ── SECTION ──────────────────────────────────────────────── */
.apt-section { margin-bottom: 36px; }

.apt-section__header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 16px;
}
.apt-section__title {
    display: flex; align-items: center; gap: 10px;
    font-size: 1.05rem; font-weight: 700; color: var(--text-dark); margin: 0;
}
.apt-section__title i { font-size: 1.1rem; }
.apt-section__title .count {
    background: var(--surface-light); color: var(--text-muted);
    border-radius: 99px; padding: 2px 10px; font-size: .78rem; font-weight: 600;
}

/* Color accents per section */
.apt-section--upcoming   .apt-section__title i { color: var(--primary-green); }
.apt-section--late      .apt-section__title i { color: #F59E0B; }
.apt-section--confirmed .apt-section__title i { color: #6366f1; }
.apt-section--overdue   .apt-section__title i { color: var(--error-red); }

.apt-section--confirmed .apt-card { border-color: #c7d2fe; background: #eef2ff; }
.apt-section--confirmed .apt-card:hover { border-color: #6366f1; }

/* ── CARD LIST ────────────────────────────────────────────── */
.apt-list { display: flex; flex-direction: column; gap: 10px; }

.apt-card {
    display: flex; align-items: center; gap: 16px;
    background: var(--card-bg); border: 1.5px solid var(--border-light);
    border-radius: 14px; padding: 14px 18px;
    transition: var(--transition-quick);
    animation: fadeUp .3s ease both;
}
.apt-card:hover { border-color: var(--primary-green); box-shadow: 0 4px 16px rgba(16,185,129,.08); }

.apt-section--late    .apt-card { border-color: #FDE68A; background: #FFFBEB; }
.apt-section--late    .apt-card:hover { border-color: #F59E0B; }
.apt-section--overdue .apt-card { border-color: #FECACA; background: #FFF5F5; }
.apt-section--overdue .apt-card:hover { border-color: var(--error-red); }

@keyframes fadeUp { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

/* Avatar */
.apt-card__avatar {
    width: 44px; height: 44px; border-radius: 50%; object-fit: cover;
    border: 2px solid var(--border-light); flex-shrink: 0;
}

/* Info */
.apt-card__info { flex: 1; min-width: 0; }
.apt-card__client { font-weight: 700; font-size: .92rem; color: var(--text-dark); }
.apt-card__service { font-size: .8rem; color: var(--text-muted); margin-top: 2px;
    display: flex; align-items: center; gap: 5px; }

/* Datetime */
.apt-card__datetime { text-align: right; flex-shrink: 0; }
.apt-card__time { font-size: 1.05rem; font-weight: 800; color: var(--text-dark); line-height: 1; }
.apt-card__date { font-size: .75rem; color: var(--text-muted); margin-top: 3px; }

/* Late badge */
.apt-card__late-badge {
    background: #FEF3C7; color: #D97706;
    border-radius: 8px; padding: 4px 10px;
    font-size: .75rem; font-weight: 700; white-space: nowrap; flex-shrink: 0;
}

/* Empty */
.apt-empty {
    text-align: center; padding: 28px; color: var(--text-muted);
    background: var(--surface-light); border-radius: 12px;
    border: 1.5px dashed var(--border-light); font-size: .88rem;
}
.apt-empty i { display: block; font-size: 1.6rem; margin-bottom: 8px; opacity: .4; }

/* Show more */
.show-more-wrap { margin-top: 10px; text-align: center; }
.btn-show-more {
    background: none; border: 1.5px solid var(--border-light); border-radius: 10px;
    padding: 8px 24px; font-size: .85rem; font-weight: 600; color: var(--text-muted);
    cursor: pointer; transition: var(--transition-quick);
    display: inline-flex; align-items: center; gap: 6px;
}
.btn-show-more:hover { border-color: var(--primary-green); color: var(--primary-green); }

/* Divider */

/* ── Кнопки действий ─────────────────────────────────────── */
.btn-confirm {
    display: inline-flex; align-items: center; gap: 5px;
    background: none; color: #6366f1;
    border: 1.5px solid #c7d2fe; border-radius: 8px; padding: 6px 12px;
    font-size: .78rem; font-weight: 700; cursor: pointer;
    transition: var(--transition-quick); white-space: nowrap; flex-shrink: 0;
}
.btn-confirm:hover { background: #eef2ff; border-color: #6366f1; }

.btn-complete {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--primary-green); color: #fff;
    border: none; border-radius: 8px; padding: 6px 12px;
    font-size: .78rem; font-weight: 700; cursor: pointer;
    transition: var(--transition-quick); white-space: nowrap; flex-shrink: 0;
}
.btn-complete:hover { background: var(--dark-green); }

.btn-missed {
    display: inline-flex; align-items: center; gap: 5px;
    background: none; color: var(--error-red);
    border: 1.5px solid #FECACA; border-radius: 8px; padding: 6px 12px;
    font-size: .78rem; font-weight: 700; cursor: pointer;
    transition: var(--transition-quick); white-space: nowrap; flex-shrink: 0;
}
.btn-missed:hover { background: var(--error-bg); border-color: var(--error-red); }

/* ── Модальные окна ───────────────────────────────────────── */
.modal-overlay {
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,.45); backdrop-filter: blur(3px);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: opacity .25s ease;
}
.modal-overlay.visible { opacity: 1; pointer-events: all; }

.modal-box {
    background: #fff; border-radius: 20px; padding: 0;
    max-width: 460px; width: 92%;
    box-shadow: 0 24px 60px rgba(0,0,0,.18);
    transform: scale(.93) translateY(12px);
    transition: transform .25s ease;
}
.modal-box--sm { max-width: 380px; }
.modal-overlay.visible .modal-box { transform: scale(1) translateY(0); }

.modal-box__header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px; border-bottom: 1px solid var(--border-light);
}
.modal-box__title {
    margin: 0; font-size: 1rem; font-weight: 700; color: var(--text-dark);
    display: flex; align-items: center; gap: 8px;
}
.modal-box__title i { color: var(--primary-green); }
.modal-box__close {
    background: none; border: none; color: var(--text-muted);
    cursor: pointer; font-size: 1rem; padding: 4px; border-radius: 6px;
    transition: var(--transition-quick);
}
.modal-box__close:hover { background: var(--surface-light); color: var(--text-dark); }
.modal-box__body { padding: 24px; }

.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: .83rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px; }
.form-control {
    width: 100%; padding: .55rem .75rem;
    border: 1.5px solid var(--border-light); border-radius: 9px;
    font-size: .88rem; outline: none; transition: border-color .2s;
    background: var(--surface-light); box-sizing: border-box;
}
.form-control:focus { border-color: var(--primary-green); background: #fff; }

.payment-toggle { display: flex; gap: 10px; }
.payment-option {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px;
    border: 1.5px solid var(--border-light); border-radius: 10px; padding: 10px;
    cursor: pointer; transition: var(--transition-quick); font-size: .88rem; font-weight: 600;
}
.payment-option input { display: none; }
.payment-option:has(input:checked) {
    border-color: var(--primary-green); background: var(--light-green); color: var(--dark-green);
}

.btn-submit-complete {
    width: 100%; padding: 12px; border: none; border-radius: 10px;
    background: var(--primary-green); color: #fff;
    font-size: .95rem; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: var(--transition-quick); margin-top: 4px;
}
.btn-submit-complete:hover { background: var(--dark-green); }

.btn-cancel-modal {
    flex: 1; padding: 10px; border: 1.5px solid var(--border-light);
    border-radius: 10px; background: none; font-size: .9rem; font-weight: 600;
    color: var(--text-muted); cursor: pointer; transition: var(--transition-quick);
}
.btn-cancel-modal:hover { border-color: var(--text-muted); }

.confirmed-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: #eef2ff; color: #6366f1; border-radius: 8px; padding: 6px 12px;
    font-size: .78rem; font-weight: 700; white-space: nowrap; flex-shrink: 0;
}

.btn-submit-confirm {
    flex: 1; padding: 10px; border: none; border-radius: 10px;
    background: #6366f1; color: #fff;
    font-size: .9rem; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    transition: var(--transition-quick);
}
.btn-submit-confirm:hover { background: #4f46e5; }

.btn-submit-miss {
    flex: 1; padding: 10px; border: none; border-radius: 10px;
    background: var(--error-red); color: #fff;
    font-size: .9rem; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    transition: var(--transition-quick);
}
.btn-submit-miss:hover { background: #dc2626; }

.section-divider {
    border: none; border-top: 1.5px dashed var(--border-light); margin: 8px 0 36px;
}
</style>
@endpush

@section('content')
@php $now = now(); @endphp
<div class="master-dashboard">
<div class="container" style="padding-top: 36px;">

    {{-- Навигация --}}
    <nav class="profile-nav">
        <a href="{{ route('master.profile.index') }}" class="profile-nav__link">
            <i class="bi bi-person-circle"></i> Мой профиль
        </a>
        <a href="{{ route('master.appointments') }}" class="profile-nav__link active">
            <i class="bi bi-calendar-check"></i> Записи
        </a>
        <a href="{{ route('master.profile.settings') }}" class="profile-nav__link">
            <i class="bi bi-gear"></i> Настройки
        </a>
    </nav>


    {{-- ══ 1. ПРЕДСТОЯЩИЕ ══ --}}
    <div class="apt-section apt-section--upcoming">
        <div class="apt-section__header">
            <h2 class="apt-section__title">
                <i class="bi bi-calendar-check"></i>
                Предстоящие записи
                <span class="count">{{ $upcoming->count() }}</span>
            </h2>
        </div>

        @if($upcoming->isEmpty())
            <div class="apt-empty">
                <i class="bi bi-calendar-x"></i>
                Предстоящих записей нет
            </div>
        @else
            <div class="apt-list" id="upcomingList">
                @foreach($upcoming as $i => $apt)
                    <div class="apt-card" style="{{ $i >= 6 ? 'display:none' : '' }}; animation-delay: {{ $i * 0.04 }}s">
                        <img src="{{ $apt->client->avatar_url ? Storage::url($apt->client->avatar_url) : asset('images/default-avatar.png') }}"
                             class="apt-card__avatar" alt="{{ $apt->client->full_name }}">
                        <div class="apt-card__info">
                            <div class="apt-card__client">{{ $apt->client->full_name }}</div>
                            <div class="apt-card__service">
                                <i class="{{ $apt->service->icon ?? 'bi bi-gem' }}"></i>
                                {{ $apt->service->name }} · {{ $apt->service->duration }} мин
                            </div>
                        </div>
                        <div class="apt-card__datetime">
                            <div class="apt-card__time">{{ substr($apt->time, 0, 5) }}</div>
                            <div class="apt-card__date">
                                {{ \Carbon\Carbon::parse($apt->date)->locale('ru')->isoFormat('D MMM') }}
                            </div>
                        </div>
                        <button class="btn-confirm"
                                onclick="openConfirmModal({{ $apt->id }})"
                                title="Подтвердить приход клиента">
                            <i class="bi bi-person-check"></i> Подтвердить
                        </button>
                    </div>
                @endforeach
            </div>

            @if($upcoming->count() > 6)
                <div class="show-more-wrap">
                    <button class="btn-show-more" onclick="showAll('upcomingList', this)">
                        <i class="bi bi-chevron-down"></i>
                        Показать все записи ({{ $upcoming->count() }})
                    </button>
                </div>
            @endif
        @endif
    </div>

    <hr class="section-divider">

    {{-- ══ 2. ВОЗМОЖНО ОПАЗДЫВАЮТ ══ --}}
    <div class="apt-section apt-section--late">
        <div class="apt-section__header">
            <h2 class="apt-section__title">
                <i class="bi bi-clock-history"></i>
                Возможно опаздывают
                <span class="count">{{ $late->count() }}</span>
            </h2>
        </div>

        @if($late->isEmpty())
            <div class="apt-empty">
                <i class="bi bi-clock"></i>
                Опаздывающих клиентов нет
            </div>
        @else
            <div class="apt-list" id="lateList">
                @foreach($late as $i => $apt)
                    @php
                        $aptTime  = \Carbon\Carbon::parse($apt->date . ' ' . $apt->time);
                        $minsLate = $aptTime->diffInMinutes(now());
                    @endphp
                    <div class="apt-card" style="{{ $i >= 6 ? 'display:none' : '' }}; animation-delay: {{ $i * 0.04 }}s">
                        <img src="{{ $apt->client->avatar_url ? Storage::url($apt->client->avatar_url) : asset('images/default-avatar.png') }}"
                             class="apt-card__avatar" alt="{{ $apt->client->full_name }}">
                        <div class="apt-card__info">
                            <div class="apt-card__client">{{ $apt->client->full_name }}</div>
                            <div class="apt-card__service">
                                <i class="{{ $apt->service->icon ?? 'bi bi-gem' }}"></i>
                                {{ $apt->service->name }} · {{ $apt->service->duration }} мин
                            </div>
                        </div>
                        <div class="apt-card__late-badge">
                            +{{ $minsLate }} мин
                        </div>
                        <div class="apt-card__datetime">
                            <div class="apt-card__time">{{ substr($apt->time, 0, 5) }}</div>
                            <div class="apt-card__date">сегодня</div>
                        </div>
                        <button class="btn-confirm"
                                onclick="openConfirmModal({{ $apt->id }})"
                                title="Подтвердить приход клиента">
                            <i class="bi bi-person-check"></i> Подтвердить
                        </button>
                    </div>
                @endforeach
            </div>

            @if($late->count() > 6)
                <div class="show-more-wrap">
                    <button class="btn-show-more" onclick="showAll('lateList', this)">
                        <i class="bi bi-chevron-down"></i>
                        Показать все ({{ $late->count() }})
                    </button>
                </div>
            @endif
        @endif
    </div>

    <hr class="section-divider">

    {{-- ══ 3. ПОДТВЕРЖДЁННЫЕ ══ --}}
    <div class="apt-section apt-section--confirmed">
        <div class="apt-section__header">
            <h2 class="apt-section__title">
                <i class="bi bi-person-check-fill"></i>
                Клиент пришёл
                <span class="count">{{ $confirmed->count() }}</span>
            </h2>
        </div>

        @if($confirmed->isEmpty())
            <div class="apt-empty">
                <i class="bi bi-person-x"></i>
                Подтверждённых записей нет
            </div>
        @else
            <div class="apt-list" id="confirmedList">
                @foreach($confirmed as $i => $apt)
                    <div class="apt-card" style="{{ $i >= 6 ? 'display:none' : '' }}; animation-delay: {{ $i * 0.04 }}s">
                        <img src="{{ $apt->client->avatar_url ? Storage::url($apt->client->avatar_url) : asset('images/default-avatar.png') }}"
                             class="apt-card__avatar" alt="{{ $apt->client->full_name }}">
                        <div class="apt-card__info">
                            <div class="apt-card__client">{{ $apt->client->full_name }}</div>
                            <div class="apt-card__service">
                                <i class="{{ $apt->service->icon ?? 'bi bi-gem' }}"></i>
                                {{ $apt->service->name }} · {{ $apt->service->duration }} мин
                            </div>
                        </div>
                        <div class="apt-card__datetime">
                            <div class="apt-card__time">{{ substr($apt->time, 0, 5) }}</div>
                            <div class="apt-card__date">
                                {{ \Carbon\Carbon::parse($apt->date)->locale('ru')->isoFormat('D MMM') }}
                            </div>
                        </div>
                        <button class="btn-complete"
                                onclick="openCompleteModal({{ $apt->id }}, '{{ $apt->service->price }}')"
                                title="Завершить запись">
                            <i class="bi bi-check-lg"></i> Завершено
                        </button>
                    </div>
                @endforeach
            </div>

            @if($confirmed->count() > 6)
                <div class="show-more-wrap">
                    <button class="btn-show-more" onclick="showAll('confirmedList', this)">
                        <i class="bi bi-chevron-down"></i>
                        Показать все ({{ $confirmed->count() }})
                    </button>
                </div>
            @endif
        @endif
    </div>

    <hr class="section-divider">

    {{-- ══ 4. ПРОСРОЧЕННЫЕ ══ --}}
    <div class="apt-section apt-section--overdue">
        <div class="apt-section__header">
            <h2 class="apt-section__title">
                <i class="bi bi-exclamation-circle"></i>
                Просроченные записи
                <span class="count">{{ $overdue->count() }}</span>
            </h2>
        </div>

        @if($overdue->isEmpty())
            <div class="apt-empty">
                <i class="bi bi-check-circle"></i>
                Просроченных записей нет
            </div>
        @else
            <div class="apt-list" id="overdueList">
                @foreach($overdue as $i => $apt)
                    <div class="apt-card" style="{{ $i >= 6 ? 'display:none' : '' }}; animation-delay: {{ $i * 0.04 }}s">
                        <img src="{{ $apt->client->avatar_url ? Storage::url($apt->client->avatar_url) : asset('images/default-avatar.png') }}"
                             class="apt-card__avatar" alt="{{ $apt->client->full_name }}">
                        <div class="apt-card__info">
                            <div class="apt-card__client">{{ $apt->client->full_name }}</div>
                            <div class="apt-card__service">
                                <i class="{{ $apt->service->icon ?? 'bi bi-gem' }}"></i>
                                {{ $apt->service->name }} · {{ $apt->service->duration }} мин
                            </div>
                        </div>
                        <div class="apt-card__datetime">
                            <div class="apt-card__time">{{ substr($apt->time, 0, 5) }}</div>
                            <div class="apt-card__date">
                                {{ \Carbon\Carbon::parse($apt->date)->locale('ru')->isoFormat('D MMM') }}
                            </div>
                        </div>
                        <button class="btn-missed"
                                onclick="openMissModal({{ $apt->id }})"
                                title="Пометить как пропущено">
                            <i class="bi bi-x-lg"></i> Пропущено
                        </button>
                    </div>
                @endforeach
            </div>

            @if($overdue->count() > 6)
                <div class="show-more-wrap">
                    <button class="btn-show-more" onclick="showAll('overdueList', this)">
                        <i class="bi bi-chevron-down"></i>
                        Показать все ({{ $overdue->count() }})
                    </button>
                </div>
            @endif
        @endif
    </div>

</div>
</div>

{{-- Модалка: Подтвердить приход --}}
<div class="modal-overlay" id="confirmModalOverlay" onclick="closeConfirmModal()">
    <div class="modal-box modal-box--sm" onclick="event.stopPropagation()">
        <div class="modal-box__header">
            <h3 class="modal-box__title"><i class="bi bi-person-check"></i> Подтвердить приход</h3>
            <button class="modal-box__close" onclick="closeConfirmModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-box__body">
            <p style="color: var(--text-muted); font-size: .9rem; margin: 0 0 20px;">
                Клиент пришёл на процедуру. Подтвердите присутствие — после этого запись можно завершить.
            </p>
            <div style="display:flex; gap:10px;">
                <button class="btn-cancel-modal" onclick="closeConfirmModal()">Отмена</button>
                <button class="btn-submit-confirm" id="btnConfirmArrival">
                    <i class="bi bi-person-check"></i> Подтвердить
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Модалка: Завершить запись --}}
<div class="modal-overlay" id="completeModalOverlay" onclick="closeCompleteModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <div class="modal-box__header">
            <h3 class="modal-box__title"><i class="bi bi-check-circle"></i> Завершить запись</h3>
            <button class="modal-box__close" onclick="closeCompleteModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-box__body">
            <form id="completeForm">
                @csrf

                <div class="form-group">
                    <label class="form-label">Сумма оплаты</label>
                    <input type="number" id="cAmount" name="amount" class="form-control"
                           placeholder="0" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Способ оплаты</label>
                    <div class="payment-toggle">
                        <label class="payment-option">
                            <input type="radio" name="payment_type" value="cash" checked onchange="toggleProof(this)">
                            <span><i class="bi bi-cash"></i> Наличные</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_type" value="transfer" onchange="toggleProof(this)">
                            <span><i class="bi bi-phone"></i> Перевод</span>
                        </label>
                    </div>
                </div>

                <div class="form-group" id="proofGroup" style="display:none">
                    <label class="form-label">Скриншот подтверждения перевода</label>
                    <input type="file" id="cProof" name="payment_proof" class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="form-group">
                    <label class="form-label">Заметки (необязательно)</label>
                    <textarea name="notes" id="cNotes" class="form-control" rows="2"
                              placeholder="Комментарий к записи…"></textarea>
                </div>

                <button type="submit" class="btn-submit-complete">
                    <i class="bi bi-check-lg"></i> Подтвердить завершение
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Модалка: Пропущено --}}
<div class="modal-overlay" id="missModalOverlay" onclick="closeMissModal()">
    <div class="modal-box modal-box--sm" onclick="event.stopPropagation()">
        <div class="modal-box__header">
            <h3 class="modal-box__title"><i class="bi bi-x-circle"></i> Пометить как пропущено</h3>
            <button class="modal-box__close" onclick="closeMissModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-box__body">
            <p style="color: var(--text-muted); font-size: .9rem; margin: 0 0 20px;">
                Клиент не пришёл на запись. Подтвердите, чтобы пометить её как пропущенную.
            </p>
            <div style="display:flex; gap:10px;">
                <button class="btn-cancel-modal" onclick="closeMissModal()">Отмена</button>
                <button class="btn-submit-miss" id="btnConfirmMiss">
                    <i class="bi bi-x-lg"></i> Пропущено
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showAll(listId, btn) {
    document.querySelectorAll(`#${listId} .apt-card`).forEach(card => {
        card.style.display = 'flex';
    });
    btn.closest('.show-more-wrap').remove();
}

// ── Complete modal ────────────────────────────────────────
let currentAppointmentId = null;

function openCompleteModal(id, amount) {
    currentAppointmentId = id;
    document.getElementById('cAmount').value = amount ?? '';
    document.getElementById('cProof').value = '';
    document.getElementById('cNotes').value = '';
    document.querySelector('input[name=payment_type][value=cash]').checked = true;
    document.getElementById('proofGroup').style.display = 'none';
    document.getElementById('completeModalOverlay').classList.add('visible');
}

function closeCompleteModal() {
    document.getElementById('completeModalOverlay').classList.remove('visible');
}

function toggleProof(radio) {
    document.getElementById('proofGroup').style.display =
        radio.value === 'transfer' ? 'block' : 'none';
}

document.getElementById('completeForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const url = `/master-profile/appointments/${currentAppointmentId}/complete`;

    try {
        const res  = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-HTTP-Method-Override': 'PATCH',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });
        const data = await res.json();

        if (data.success) {
            closeCompleteModal();
            location.reload();
        }
    } catch (err) {
        console.error(err);
    }
});

// ── Confirm modal ────────────────────────────────────────
let currentConfirmId = null;

function openConfirmModal(id) {
    currentConfirmId = id;
    document.getElementById('confirmModalOverlay').classList.add('visible');
}

function closeConfirmModal() {
    document.getElementById('confirmModalOverlay').classList.remove('visible');
}

document.getElementById('btnConfirmArrival').addEventListener('click', async function () {
    const url = `/master-profile/appointments/${currentConfirmId}/confirm`;
    const CSRF = document.querySelector('meta[name=csrf-token]').content;

    try {
        const res  = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'X-HTTP-Method-Override': 'PATCH',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const data = await res.json();

        if (data.success) {
            closeConfirmModal();
            location.reload();
        }
    } catch (err) {
        console.error(err);
    }
});

// ── Miss modal ────────────────────────────────────────────
let currentMissId = null;

function openMissModal(id) {
    currentMissId = id;
    document.getElementById('missModalOverlay').classList.add('visible');
}

function closeMissModal() {
    document.getElementById('missModalOverlay').classList.remove('visible');
}

document.getElementById('btnConfirmMiss').addEventListener('click', async function () {
    const url = `/master-profile/appointments/${currentMissId}/miss`;

    try {
        const res  = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-HTTP-Method-Override': 'PATCH',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const data = await res.json();

        if (data.success) {
            closeMissModal();
            location.reload();
        }
    } catch (err) {
        console.error(err);
    }
});

// Закрытие по Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeCompleteModal(); closeMissModal(); closeConfirmModal(); }
});
</script>
@endpush