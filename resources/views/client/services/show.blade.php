@extends('layouts.main')

@section('title', $service->name)

@push('styles')
<style>
:root {
    --primary-green: #10B981;
    --light-green: #ECFDF5;
    --dark-green: #047857;
    --text-primary: #111827;
    --text-secondary: #6B7280;
    --surface-white: #FFFFFF;
    --surface-light: #F9FAFB;
    --border-light: #E5E7EB;
    --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── PAGE LAYOUT ──────────────────────────────────────────── */
.show-page { padding: 40px 0 100px; }

.show-grid {
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 32px;
    align-items: start;
}
@media (max-width: 1024px) { .show-grid { grid-template-columns: 1fr; } }

/* ── BREADCRUMB ───────────────────────────────────────────── */
.breadcrumb-row {
    display: flex; align-items: center; gap: 8px;
    font-size: .85rem; color: var(--text-secondary);
    margin-bottom: 28px;
}
.breadcrumb-row a { color: var(--text-secondary); text-decoration: none; transition: var(--transition); }
.breadcrumb-row a:hover { color: var(--primary-green); }
.breadcrumb-row i { font-size: .7rem; }

/* ── SERVICE INFO CARD ────────────────────────────────────── */
.service-info-card {
    background: var(--surface-white);
    border: 1px solid var(--border-light);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
}

.service-info-header {
    padding: 36px 36px 28px;
    background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
    border-bottom: 1px solid var(--border-light);
    display: flex;
    gap: 20px;
    align-items: flex-start;
}
.service-info-icon {
    width: 68px; height: 68px; border-radius: 18px;
    background: var(--light-green);
    display: flex; align-items: center; justify-content: center;
    color: var(--primary-green); font-size: 2rem; flex-shrink: 0;
}
.service-info-title { font-size: 1.75rem; font-weight: 800; color: var(--text-primary); margin: 0 0 8px; line-height: 1.2; }
.service-info-badges { display: flex; gap: 8px; flex-wrap: wrap; }

.badge-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 99px;
    font-size: .78rem; font-weight: 600;
}
.badge-pill.green  { background: var(--light-green); color: var(--dark-green); }
.badge-pill.gray   { background: var(--surface-light); color: var(--text-secondary); border: 1px solid var(--border-light); }
.badge-pill.yellow { background: #FEF3C7; color: #D97706; }
.badge-pill.red    { background: #FEE2E2; color: #DC2626; }

.service-info-body { padding: 28px 36px; }
.service-description-text { font-size: 1rem; line-height: 1.75; color: var(--text-secondary); margin: 0; }

.service-price-row {
    display: flex; align-items: center; justify-content: space-between;
    margin-top: 28px; padding-top: 24px; border-top: 1px solid var(--border-light);
    flex-wrap: wrap; gap: 12px;
}
.price-main { font-size: 2rem; font-weight: 800; color: var(--primary-green); }
.price-original { font-size: 1rem; color: var(--text-secondary); text-decoration: line-through; margin-right: 8px; }
.price-meta { font-size: .85rem; color: var(--text-secondary); }

/* ── MASTERS LIST ─────────────────────────────────────────── */
.section-title {
    font-size: 1.15rem; font-weight: 700; color: var(--text-primary);
    margin: 0 0 16px; display: flex; align-items: center; gap: 8px;
}
.section-title i { color: var(--primary-green); }

.masters-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
@media (max-width: 600px) { .masters-grid { grid-template-columns: 1fr; } }

.master-card {
    border: 2px solid var(--border-light);
    border-radius: 16px; padding: 16px;
    cursor: pointer; transition: var(--transition);
    display: flex; align-items: center; gap: 12px;
    background: var(--surface-white);
    position: relative;
}
.master-card:hover { border-color: var(--primary-green); }
.master-card.selected {
    border-color: var(--primary-green);
    background: var(--light-green);
    box-shadow: 0 0 0 3px rgba(16,185,129,.12);
}
.master-card__check {
    position: absolute; top: 10px; right: 10px;
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--primary-green); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: .65rem; opacity: 0; transform: scale(.5);
    transition: var(--transition);
}
.master-card.selected .master-card__check { opacity: 1; transform: scale(1); }

.master-card__avatar {
    width: 48px; height: 48px; border-radius: 50%; object-fit: cover;
    border: 2px solid var(--border-light); flex-shrink: 0;
}
.master-card__name { font-weight: 700; font-size: .9rem; color: var(--text-primary); margin-bottom: 2px; }
.master-card__exp  { font-size: .75rem; color: var(--text-secondary); }

.no-masters {
    grid-column: 1/-1; text-align: center; padding: 32px;
    color: var(--text-secondary); font-size: .9rem;
}
.no-masters i { font-size: 2rem; display: block; margin-bottom: 8px; opacity: .4; }

/* ── CALENDAR ─────────────────────────────────────────────── */
.calendar-wrap { margin-top: 24px; }

.calendar-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 12px;
}
.calendar-nav {
    background: none; border: 1px solid var(--border-light); border-radius: 8px;
    width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: var(--transition); color: var(--text-secondary);
}
.calendar-nav:hover { border-color: var(--primary-green); color: var(--primary-green); }
.calendar-nav:disabled { opacity: .35; cursor: not-allowed; }
.calendar-month-label { font-weight: 700; font-size: .95rem; color: var(--text-primary); }

.calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
.calendar-dow {
    text-align: center; font-size: .7rem; font-weight: 700;
    text-transform: uppercase; color: var(--text-secondary); padding: 4px 0 8px;
}
.cal-day {
    aspect-ratio: 1; border-radius: 10px; border: 1.5px solid transparent;
    display: flex; align-items: center; justify-content: center;
    font-size: .82rem; font-weight: 500; cursor: pointer;
    transition: var(--transition); color: var(--text-primary);
    background: none;
}
.cal-day:hover:not(.disabled):not(.other-month) {
    border-color: var(--primary-green); color: var(--primary-green);
}
.cal-day.today { font-weight: 800; color: var(--primary-green); }
.cal-day.selected {
    background: var(--primary-green); color: #fff; border-color: var(--primary-green);
}
.cal-day.disabled, .cal-day.other-month { color: #d1d5db; cursor: not-allowed; pointer-events: none; }
.cal-day.has-slots::after {
    content: ''; display: block; width: 4px; height: 4px; border-radius: 50%;
    background: var(--primary-green); margin: 1px auto 0; position: absolute; bottom: 4px;
}
.cal-day { position: relative; }

/* ── TIME SLOTS ───────────────────────────────────────────── */
.slots-section { margin-top: 24px; }
.slots-loading { text-align: center; padding: 24px; color: var(--text-secondary); font-size: .9rem; }
.slots-loading i { animation: spin .8s linear infinite; display: block; font-size: 1.5rem; margin-bottom: 8px; }
@keyframes spin { to { transform: rotate(360deg); } }

.slots-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
@media (max-width: 480px) { .slots-grid { grid-template-columns: repeat(3, 1fr); } }

.slot-btn {
    padding: 10px 6px; border-radius: 10px; border: 1.5px solid var(--border-light);
    background: var(--surface-white); font-size: .82rem; font-weight: 600;
    cursor: pointer; transition: var(--transition); text-align: center; color: var(--text-primary);
}
.slot-btn:hover:not(.booked) { border-color: var(--primary-green); color: var(--primary-green); }
.slot-btn.selected { background: var(--primary-green); color: #fff; border-color: var(--primary-green); }
.slot-btn.booked {
    background: var(--surface-light); color: #d1d5db;
    cursor: not-allowed; text-decoration: line-through; border-color: transparent;
}

.slots-empty { text-align: center; padding: 24px; color: var(--text-secondary); font-size: .88rem; }
.slots-empty i { font-size: 1.6rem; display: block; margin-bottom: 8px; opacity: .4; }

/* ── BOOKING CARD (правая колонка) ────────────────────────── */
.booking-card {
    background: var(--surface-white);
    border: 1px solid var(--border-light);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
    position: sticky; top: 90px;
}
.booking-card__header {
    padding: 24px 28px 20px;
    background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
}
.booking-card__title { font-size: 1.1rem; font-weight: 700; color: #fff; margin: 0 0 4px; }
.booking-card__subtitle { font-size: .82rem; color: rgba(255,255,255,.8); margin: 0; }

.booking-card__body { padding: 24px 28px; }

/* Summary rows */
.booking-summary { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
.booking-row {
    display: flex; justify-content: space-between; align-items: center;
    font-size: .88rem;
}
.booking-row__label { color: var(--text-secondary); }
.booking-row__value { font-weight: 600; color: var(--text-primary); text-align: right; max-width: 60%; }
.booking-row__value.empty { color: #d1d5db; font-weight: 400; font-style: italic; }

.booking-divider { border: none; border-top: 1px solid var(--border-light); margin: 16px 0; }

.booking-total { font-size: 1.25rem; font-weight: 800; color: var(--primary-green); }

/* Submit button */
.btn-book {
    width: 100%; padding: 14px;
    background: var(--primary-green); color: #fff;
    border: none; border-radius: 12px; font-size: 1rem; font-weight: 700;
    cursor: pointer; transition: var(--transition);
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin-top: 20px;
}
.btn-book:hover:not(:disabled) { background: var(--dark-green); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(16,185,129,.3); }
.btn-book:disabled { background: #d1d5db; cursor: not-allowed; transform: none; box-shadow: none; }
.btn-book.loading { pointer-events: none; }
.btn-book.loading i { animation: spin .6s linear infinite; }

/* Success state */
.booking-success {
    display: none; text-align: center; padding: 16px 0;
    animation: fadeUp .4s ease both;
}
@keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
.booking-success__icon { font-size: 2.5rem; color: var(--primary-green); margin-bottom: 12px; }
.booking-success__title { font-weight: 700; font-size: 1rem; color: var(--text-primary); margin-bottom: 6px; }
.booking-success__text { font-size: .85rem; color: var(--text-secondary); }

/* ── HINT STEP ────────────────────────────────────────────── */
.step-hint {
    display: flex; align-items: center; gap: 10px; padding: 12px 16px;
    background: #FFF7ED; border: 1px solid #FED7AA; border-radius: 12px;
    font-size: .83rem; color: #9A3412; margin-top: 16px;
}
.step-hint i { flex-shrink: 0; }
/* ── ERROR MODAL ──────────────────────────────────────────── */
.error-modal-overlay {
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,.45); backdrop-filter: blur(3px);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity .25s ease;
}
.error-modal-overlay.visible { opacity: 1; pointer-events: all; }

.error-modal {
    background: #fff; border-radius: 20px; padding: 36px 32px;
    max-width: 400px; width: 90%; text-align: center;
    box-shadow: 0 24px 60px rgba(0,0,0,.18);
    transform: scale(.92) translateY(12px);
    transition: transform .25s ease;
}
.error-modal-overlay.visible .error-modal { transform: scale(1) translateY(0); }

.error-modal__icon {
    font-size: 2.8rem; color: #EF4444; margin-bottom: 14px; line-height: 1;
}
.error-modal__title {
    font-size: 1.1rem; font-weight: 800; color: var(--text-primary); margin: 0 0 8px;
}
.error-modal__text {
    font-size: .9rem; color: var(--text-secondary); line-height: 1.6; margin: 0 0 24px;
}
.error-modal__btn {
    background: var(--primary-green); color: #fff;
    border: none; border-radius: 10px; padding: 11px 32px;
    font-size: .95rem; font-weight: 700; cursor: pointer;
    transition: background .2s;
}
.error-modal__btn:hover { background: var(--dark-green); }

</style>
@endpush

@section('content')
<div class="show-page">
<div class="container">

    {{-- Хлебные крошки --}}
    <div class="breadcrumb-row">
        <a href="{{ route('services.index') }}">Услуги</a>
        <i class="bi bi-chevron-right"></i>
        <span>{{ $service->name }}</span>
    </div>

    <div class="show-grid">

        {{-- ════════════════════════════════════════
             ЛЕВАЯ КОЛОНКА — инфо + выбор
        ════════════════════════════════════════ --}}
        <div>

            {{-- Карточка услуги --}}
            <div class="service-info-card">
                <div class="service-info-header">
                    <div class="service-info-icon">
                        <i class="{{ $service->icon ?? 'bi bi-gem' }}"></i>
                    </div>
                    <div>
                        <h1 class="service-info-title">{{ $service->name }}</h1>
                        <div class="service-info-badges">
                            <span class="badge-pill gray">
                                <i class="bi bi-clock"></i> {{ $service->duration }} мин
                            </span>
                            @if ($service->category)
                                <span class="badge-pill gray">
                                    <i class="bi bi-tag"></i> {{ $service->category->name }}
                                </span>
                            @endif
                            @if ($service->difficulty)
                                @php
                                    $dc = match($service->difficulty->slug ?? 'easy') {
                                        'hard' => 'red', 'medium' => 'yellow', default => 'green'
                                    };
                                @endphp
                                <span class="badge-pill {{ $dc }}">
                                    <i class="{{ $service->difficulty->icon }}"></i>
                                    {{ $service->difficulty->label }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="service-info-body">
                    <p class="service-description-text">{{ $service->description }}</p>
                    <div class="service-price-row">
                        <div>
                            <div class="price-main">
                                @if ($service->original_price && $service->original_price > $service->price)
                                    <span class="price-original">{{ number_format($service->original_price, 0, '.', ' ') }} ₽</span>
                                @endif
                                {{ number_format($service->price, 0, '.', ' ') }} ₽
                            </div>
                        </div>
                        <span class="price-meta"><i class="bi bi-clock me-1"></i>{{ $service->duration }} минут</span>
                    </div>
                </div>
            </div>

            {{-- ШАГ 1: Выбор мастера --}}
            <div style="margin-top: 32px;">
                <h2 class="section-title"><i class="bi bi-person-badge"></i> Шаг 1 — Выберите мастера</h2>
                <div class="masters-grid">
                    @forelse ($masters as $master)
                        <div class="master-card"
                             data-master-id="{{ $master->id }}"
                             data-master-name="{{ $master->full_name }}"
                             onclick="selectMaster(this)">
                            <span class="master-card__check"><i class="bi bi-check"></i></span>
                            <img src="{{ $master->avatar_url ? Storage::url($master->avatar_url) : asset('images/default-avatar.jpg') }}"
                                 alt="{{ $master->full_name }}"
                                 class="master-card__avatar">
                            <div>
                                <div class="master-card__name">{{ $master->full_name }}</div>
                                <div class="master-card__exp">
                                    @if ($master->masterProfile?->experience_years)
                                        Опыт {{ $master->masterProfile->experience_years }} лет
                                    @else
                                        Специалист
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="no-masters">
                            <i class="bi bi-person-x"></i>
                            Нет доступных мастеров для этой услуги
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- ШАГ 2: Выбор даты (календарь) --}}
            <div class="calendar-wrap" id="calendarSection" style="display:none; margin-top: 32px;">
                <h2 class="section-title"><i class="bi bi-calendar3"></i> Шаг 2 — Выберите дату</h2>
                <div style="background: var(--surface-white); border: 1px solid var(--border-light); border-radius: 16px; padding: 20px;">
                    <div class="calendar-header">
                        <button class="calendar-nav" id="calPrev"><i class="bi bi-chevron-left"></i></button>
                        <span class="calendar-month-label" id="calMonthLabel"></span>
                        <button class="calendar-nav" id="calNext"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <div class="calendar-grid" id="calGrid"></div>
                </div>
            </div>

            {{-- ШАГ 3: Выбор времени --}}
            <div class="slots-section" id="slotsSection" style="display:none; margin-top: 32px;">
                <h2 class="section-title"><i class="bi bi-clock"></i> Шаг 3 — Выберите время</h2>
                <div id="slotsContainer">
                    <div class="slots-loading" id="slotsLoading" style="display:none;">
                        <i class="bi bi-arrow-repeat"></i> Загружаем доступное время…
                    </div>
                    <div id="slotsGrid"></div>
                </div>
            </div>

        </div>

        {{-- ════════════════════════════════════════
             ПРАВАЯ КОЛОНКА — итог + кнопка
        ════════════════════════════════════════ --}}
        <div>
            <div class="booking-card">
                <div class="booking-card__header">
                    <p class="booking-card__title">Ваша запись</p>
                    <p class="booking-card__subtitle">Заполните все шаги для бронирования</p>
                </div>
                <div class="booking-card__body">

                    {{-- Форма (скрытые поля) --}}
                    <form id="bookingForm">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="master_id"  id="fMasterId">
                        <input type="hidden" name="date"       id="fDate">
                        <input type="hidden" name="time"       id="fTime">
                    </form>

                    <div class="booking-summary" id="bookingSummary">
                        <div class="booking-row">
                            <span class="booking-row__label">Услуга</span>
                            <span class="booking-row__value">{{ $service->name }}</span>
                        </div>
                        <div class="booking-row">
                            <span class="booking-row__label">Мастер</span>
                            <span class="booking-row__value empty" id="summaryMaster">не выбран</span>
                        </div>
                        <div class="booking-row">
                            <span class="booking-row__label">Дата</span>
                            <span class="booking-row__value empty" id="summaryDate">не выбрана</span>
                        </div>
                        <div class="booking-row">
                            <span class="booking-row__label">Время</span>
                            <span class="booking-row__value empty" id="summaryTime">не выбрано</span>
                        </div>
                        <div class="booking-row">
                            <span class="booking-row__label">Длительность</span>
                            <span class="booking-row__value">{{ $service->duration }} мин</span>
                        </div>
                        <hr class="booking-divider">
                        <div class="booking-row">
                            <span class="booking-row__label" style="font-weight:700;">Итого</span>
                            <span class="booking-total">{{ number_format($service->price, 0, '.', ' ') }} ₽</span>
                        </div>
                    </div>

                    <button class="btn-book" id="btnBook" disabled>
                        <i class="bi bi-calendar-check"></i>
                        Забронировать
                    </button>

                    {{-- Успех --}}
                    <div class="booking-success" id="bookingSuccess">
                        <div class="booking-success__icon"><i class="bi bi-check-circle-fill"></i></div>
                        <div class="booking-success__title">Запись создана!</div>
                        <div class="booking-success__text" id="successText"></div>
                    </div>

                </div>
            </div>

            @guest
                <div class="step-hint" style="margin-top: 16px;">
                    <i class="bi bi-lock"></i>
                    <span>Для бронирования необходимо <a href="{{ route('login') }}" style="color:inherit;font-weight:700;">войти в аккаунт</a></span>
                </div>
            @endguest
        </div>

    </div>
</div>
</div>

{{-- Модальное окно ошибки --}}
<div class="error-modal-overlay" id="errorModalOverlay" onclick="closeErrorModal()">
    <div class="error-modal" onclick="event.stopPropagation()">
        <div class="error-modal__icon"><i class="bi bi-exclamation-circle-fill"></i></div>
        <h3 class="error-modal__title" id="errorModalTitle">Ошибка</h3>
        <p class="error-modal__text" id="errorModalText"></p>
        <button class="error-modal__btn" onclick="closeErrorModal()">Понятно</button>
    </div>
</div>

@endsection

@push('scripts')
<script>
const SERVICE_ID  = {{ $service->id }};
const SERVICE_DURATION = {{ $service->duration }};
const SLOTS_URL   = '{{ route('services.slots') }}';
const BOOK_URL    = '{{ route('services.book') }}';
const CSRF_TOKEN  = '{{ csrf_token() }}';
const IS_AUTH     = {{ auth()->check() ? 'true' : 'false' }};

// ── Состояние ─────────────────────────────────────────────
const state = { masterId: null, masterName: null, date: null, time: null };

// ── Месяцы на русском ─────────────────────────────────────
const MONTHS = ['Январь','Февраль','Март','Апрель','Май','Июнь',
                'Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
const MONTHS_GEN = ['января','февраля','марта','апреля','мая','июня',
                    'июля','августа','сентября','октября','ноября','декабря'];
const DOWS = ['Пн','Вт','Ср','Чт','Пт','Сб','Вс'];

let calYear, calMonth;

// ════════════════════════════════════════════════════════
// ШАГ 1 — Выбор мастера
// ════════════════════════════════════════════════════════
function selectMaster(card) {
    document.querySelectorAll('.master-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');

    state.masterId   = card.dataset.masterId;
    state.masterName = card.dataset.masterName;
    state.date       = null;
    state.time       = null;

    document.getElementById('fMasterId').value = state.masterId;

    updateSummary();
    resetSlots();

    // Показываем календарь
    const calSection = document.getElementById('calendarSection');
    calSection.style.display = 'block';
    calSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    initCalendar();
}

// ════════════════════════════════════════════════════════
// ШАГ 2 — Календарь
// ════════════════════════════════════════════════════════
function initCalendar() {
    const today = new Date();
    calYear  = today.getFullYear();
    calMonth = today.getMonth();
    renderCalendar();
}

function renderCalendar() {
    const today   = new Date(); today.setHours(0,0,0,0);
    const maxDate = new Date(); maxDate.setDate(maxDate.getDate() + 60); // +60 дней вперёд

    document.getElementById('calMonthLabel').textContent = `${MONTHS[calMonth]} ${calYear}`;

    // Кнопки навигации
    const prevBtn = document.getElementById('calPrev');
    const nowYM   = new Date(); nowYM.setDate(1); nowYM.setHours(0,0,0,0);
    const curYM   = new Date(calYear, calMonth, 1);
    prevBtn.disabled = curYM <= nowYM;

    const grid  = document.getElementById('calGrid');
    grid.innerHTML = '';

    // Заголовок дней недели
    DOWS.forEach(d => {
        const el = document.createElement('div');
        el.className = 'calendar-dow';
        el.textContent = d;
        grid.appendChild(el);
    });

    // Первый день месяца (0=Вс → переводим в 0=Пн)
    const firstDay = new Date(calYear, calMonth, 1);
    let startDow = firstDay.getDay(); // 0=Sun
    startDow = startDow === 0 ? 6 : startDow - 1; // → 0=Mon

    const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();

    // Пустые ячейки до первого числа
    for (let i = 0; i < startDow; i++) {
        const el = document.createElement('button');
        el.className = 'cal-day other-month';
        grid.appendChild(el);
    }

    for (let d = 1; d <= daysInMonth; d++) {
        const date    = new Date(calYear, calMonth, d);
        const dateStr = formatDate(date);
        const el      = document.createElement('button');
        el.className  = 'cal-day';
        el.textContent = d;
        el.dataset.date = dateStr;

        const isToday   = date.getTime() === today.getTime();
        const isPast    = date < today;
        const isFuture  = date > maxDate;
        const isSelected = dateStr === state.date;

        if (isToday)    el.classList.add('today');
        if (isPast || isFuture) el.classList.add('disabled');
        if (isSelected) el.classList.add('selected');

        if (!isPast && !isFuture) {
            el.addEventListener('click', () => selectDate(dateStr, el));
        }

        grid.appendChild(el);
    }
}

function selectDate(dateStr, el) {
    state.date = dateStr;
    state.time = null;
    document.getElementById('fDate').value = dateStr;

    document.querySelectorAll('.cal-day').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    updateSummary();
    loadSlots(dateStr);

    document.getElementById('slotsSection').style.display = 'block';
}

document.getElementById('calPrev').addEventListener('click', () => {
    calMonth--;
    if (calMonth < 0) { calMonth = 11; calYear--; }
    renderCalendar();
});
document.getElementById('calNext').addEventListener('click', () => {
    calMonth++;
    if (calMonth > 11) { calMonth = 0; calYear++; }
    renderCalendar();
});

// ════════════════════════════════════════════════════════
// ШАГ 3 — Слоты времени (AJAX)
// ════════════════════════════════════════════════════════
async function loadSlots(dateStr) {
    const container = document.getElementById('slotsGrid');
    const loading   = document.getElementById('slotsLoading');

    container.innerHTML = '';
    loading.style.display = 'block';

    try {
        const params = new URLSearchParams({
            master_id:  state.masterId,
            service_id: SERVICE_ID,
            date:       dateStr,
        });

        const res  = await fetch(`${SLOTS_URL}?${params}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();

        loading.style.display = 'none';

        if (!data.slots || data.slots.length === 0) {
            container.innerHTML = `
                <div class="slots-empty">
                    <i class="bi bi-calendar-x"></i>
                    ${data.message ?? 'Нет доступных слотов на этот день'}
                </div>`;
            return;
        }

        const grid = document.createElement('div');
        grid.className = 'slots-grid';

        data.slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.className = 'slot-btn' + (slot.available ? '' : ' booked');
            btn.textContent = slot.time;
            btn.disabled = !slot.available;
            if (slot.available) {
                btn.addEventListener('click', () => selectSlot(slot.time, btn));
            }
            grid.appendChild(btn);
        });

        container.appendChild(grid);

        // Скролл к слотам
        document.getElementById('slotsSection').scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    } catch (err) {
        loading.style.display = 'none';
        container.innerHTML = `<div class="slots-empty"><i class="bi bi-exclamation-triangle"></i> Ошибка загрузки</div>`;
        console.error(err);
    }
}

function selectSlot(time, btn) {
    document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');

    state.time = time;
    document.getElementById('fTime').value = time;

    updateSummary();
    checkCanBook();
}

function resetSlots() {
    document.getElementById('slotsGrid').innerHTML = '';
    document.getElementById('slotsSection').style.display = 'none';
    document.getElementById('fDate').value = '';
    document.getElementById('fTime').value = '';
}

// ════════════════════════════════════════════════════════
// SUMMARY + SUBMIT
// ════════════════════════════════════════════════════════
function updateSummary() {
    const sm = document.getElementById('summaryMaster');
    const sd = document.getElementById('summaryDate');
    const st = document.getElementById('summaryTime');

    if (state.masterName) { sm.textContent = state.masterName; sm.classList.remove('empty'); }
    else                  { sm.textContent = 'не выбран';      sm.classList.add('empty'); }

    if (state.date) {
        const [y, m, day] = state.date.split('-').map(Number);
        sd.textContent = `${day} ${MONTHS_GEN[m - 1]} ${y}`;
        sd.classList.remove('empty');
    } else { sd.textContent = 'не выбрана'; sd.classList.add('empty'); }

    if (state.time) { st.textContent = state.time;  st.classList.remove('empty'); }
    else            { st.textContent = 'не выбрано'; st.classList.add('empty'); }
}

function checkCanBook() {
    const btn = document.getElementById('btnBook');
    btn.disabled = !(IS_AUTH && state.masterId && state.date && state.time);
}

// Бронирование
document.getElementById('btnBook').addEventListener('click', async () => {
    const btn = document.getElementById('btnBook');
    btn.classList.add('loading');
    btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Отправляем…';

    try {
        const form = document.getElementById('bookingForm');
        const body = new FormData(form);

        const res  = await fetch(BOOK_URL, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body,
        });

        const data = await res.json();

        if (data.success) {
            // Показываем успех
            document.getElementById('bookingSummary').style.display = 'none';
            btn.style.display = 'none';

            const successEl = document.getElementById('bookingSuccess');
            const [y, m, day] = state.date.split('-').map(Number);
            const dateLabel = `${day} ${MONTHS_GEN[m - 1]} ${y}`;
            document.getElementById('successText').textContent =
                `${state.masterName} · ${dateLabel} · ${state.time}`;
            successEl.style.display = 'block';

            // Перезагрузить слоты чтобы занятый слот стал недоступным
            loadSlots(state.date);
        } else {
            showErrorModal(data.message ?? 'Ошибка бронирования');
            btn.classList.remove('loading');
            btn.innerHTML = '<i class="bi bi-calendar-check"></i> Забронировать';
        }

    } catch (err) {
        console.error(err);
        showErrorModal('Ошибка сети. Попробуйте ещё раз.');
        btn.classList.remove('loading');
        btn.innerHTML = '<i class="bi bi-calendar-check"></i> Забронировать';
    }
});

// ── Helpers ───────────────────────────────────────────────
function formatDate(d) {
    const y  = d.getFullYear();
    const m  = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${dd}`;
}

function showErrorModal(message) {
    document.getElementById('errorModalText').textContent = message;
    document.getElementById('errorModalOverlay').classList.add('visible');
}

function closeErrorModal() {
    document.getElementById('errorModalOverlay').classList.remove('visible');
}

// Закрытие по Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeErrorModal();
});
</script>
@endpush