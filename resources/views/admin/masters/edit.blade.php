@extends('admin.layout')

@section('title', 'Редактировать мастера — ' . $master->full_name)

@section('content')
<div class="create-user-container">

    <div class="breadcrumbs">
        <a href="{{ route('admin.masters.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i> Мастера
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Редактирование мастера</span>
    </div>

    <div class="page-header">
        <div class="header-icon"><i class="bi bi-person-workspace"></i></div>
        <div class="header-content">
            <h1 class="page-title">{{ $master->full_name }}</h1>
            <p class="page-subtitle">Редактирование профиля мастера</p>
        </div>
    </div>

    <form action="{{ route('admin.masters.update', $master) }}"
          method="POST"
          enctype="multipart/form-data"
          class="create-form"
          id="masterForm">
        @csrf
        @method('PATCH')

        {{-- СЕКЦИЯ 1 — Аватар + Профиль --}}
        <div class="form-card">
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon"><i class="bi bi-person-badge"></i></div>
                    <div class="section-title">
                        <h3>Профиль мастера</h3>
                        <p>Фото, биография и опыт работы</p>
                    </div>
                </div>

                <div class="avatar-upload-row">
                    <div class="avatar-preview-wrap">
                        <img id="avatarPreview"
                             src="{{ $master->avatar_url ? Storage::url($master->avatar_url) : asset('images/default-avatar.png') }}"
                             alt="Аватар мастера"
                             class="avatar-preview">
                        <label for="avatar" class="avatar-edit-btn" title="Изменить фото">
                            <i class="bi bi-camera"></i>
                        </label>
                    </div>
                    <div class="avatar-upload-info">
                        <p class="avatar-hint">Загрузите фото мастера</p>
                        <p class="avatar-hint-sub">JPG, PNG или WebP · Максимум 2 МБ</p>
                        <input type="file" id="avatar" name="avatar"
                               accept="image/jpeg,image/png,image/webp"
                               class="avatar-input-hidden @error('avatar') is-invalid @enderror">
                        @error('avatar')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-grid mt-3">
                    <div class="form-group">
                        <label for="experience_years" class="form-label">
                            <i class="bi bi-award"></i> Опыт работы (лет)
                        </label>
                        <input type="number"
                               class="form-control @error('experience_years') is-invalid @enderror"
                               id="experience_years" name="experience_years"
                               value="{{ old('experience_years', $profile->experience_years ?? 0) }}"
                               min="0" max="60">
                        @error('experience_years')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-calendar"></i> В системе с</label>
                        <div class="info-field">{{ $master->created_at->format('d.m.Y') }}</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="bio" class="form-label">
                        <i class="bi bi-text-paragraph"></i> Биография
                    </label>
                    <textarea class="form-control @error('bio') is-invalid @enderror"
                              id="bio" name="bio" rows="4"
                              placeholder="Расскажите о мастере…">{{ old('bio', $profile->bio ?? '') }}</textarea>
                    @error('bio')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- СЕКЦИЯ 2 — Рабочее расписание --}}
        <div class="form-card">
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon"><i class="bi bi-calendar-week"></i></div>
                    <div class="section-title">
                        <h3>Рабочее расписание</h3>
                        <p>Укажите рабочие дни, время работы и перерыв между сеансами</p>
                    </div>
                </div>

                <div class="schedule-grid">
                    @foreach ($weekdays as $dayNum => $dayName)
                        @php
                            $block    = $schedule->get($dayNum);
                            $isActive = $block !== null;
                        @endphp

                        <div class="schedule-day {{ $isActive ? 'schedule-day--active' : '' }}" data-day="{{ $dayNum }}">
                            <div class="schedule-day-header">
                                <label class="day-toggle">
                                    <input type="checkbox"
                                           class="day-toggle__input"
                                           data-day="{{ $dayNum }}"
                                           {{ $isActive ? 'checked' : '' }}>
                                    <span class="day-toggle__slider"></span>
                                </label>
                                <span class="day-name">{{ $dayName }}</span>
                            </div>

                            <div class="time-range {{ !$isActive ? 'd-none' : '' }}" id="slots-{{ $dayNum }}">
                                <div class="time-range-row">
                                    <span class="time-range-label">С</span>
                                    <input type="time"
                                           class="form-control form-control--sm"
                                           name="schedule[{{ $dayNum }}][start]"
                                           value="{{ $block['start'] ?? '09:00' }}"
                                           min="08:00" max="22:00"
                                           {{ !$isActive ? 'disabled' : '' }}>
                                    <span class="time-range-label">До</span>
                                    <input type="time"
                                           class="form-control form-control--sm"
                                           name="schedule[{{ $dayNum }}][end]"
                                           value="{{ $block['end'] ?? '18:00' }}"
                                           min="08:00" max="22:00"
                                           {{ !$isActive ? 'disabled' : '' }}>
                                </div>
                                <div class="time-range-row" style="margin-top:.4rem">
                                    <span class="time-range-label">Перерыв</span>
                                    <select class="form-control form-control--sm"
                                            name="schedule[{{ $dayNum }}][break]"
                                            {{ !$isActive ? 'disabled' : '' }}>
                                        @foreach ([0, 10, 15, 20, 30, 45, 60] as $min)
                                            <option value="{{ $min }}"
                                                {{ ($block['break'] ?? 0) == $min ? 'selected' : '' }}>
                                                {{ $min === 0 ? 'Без перерыва' : $min . ' мин' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('schedule.*.start')<div class="form-error mt-2">{{ $message }}</div>@enderror
                @error('schedule.*.end')<div class="form-error mt-2">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- СЕКЦИЯ 3 — Услуги мастера --}}
        <div class="form-card">
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon"><i class="bi bi-stars"></i></div>
                    <div class="section-title">
                        <h3>Услуги мастера</h3>
                        <p>Выберите услуги, которые выполняет этот мастер</p>
                    </div>
                </div>

                <div class="form-group">
                    <div class="services-search-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" id="servicesSearch" class="form-control" placeholder="Поиск услуги…">
                    </div>
                </div>

                <div class="services-grid" id="servicesGrid">
                    @foreach ($services as $service)
                        @php $checked = in_array($service->id, $attachedServiceIds); @endphp
                        <label class="service-chip {{ $checked ? 'service-chip--selected' : '' }}"
                               data-service-name="{{ mb_strtolower($service->name) }}">
                            <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                                   class="service-chip__input" {{ $checked ? 'checked' : '' }}>
                            <span class="service-chip__icon">
                                <i class="{{ $service->icon ?? 'bi bi-gem' }}"></i>
                            </span>
                            <span class="service-chip__info">
                                <span class="service-chip__name">{{ $service->name }}</span>
                                <span class="service-chip__meta">
                                    {{ $service->duration }} мин · {{ number_format($service->price, 0, '.', ' ') }} ₽
                                </span>
                            </span>
                            <span class="service-chip__check"><i class="bi bi-check-lg"></i></span>
                        </label>
                    @endforeach
                </div>

                <div class="services-selected-count">
                    Выбрано: <strong id="selectedCount">{{ count($attachedServiceIds) }}</strong>
                </div>

                @error('service_ids.*')<div class="form-error mt-2">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.masters.index') }}" class="btn-cancel">
                <i class="bi bi-x-lg"></i> Отмена
            </a>
            <button type="submit" class="btn-update">
                <i class="bi bi-check-lg"></i> Сохранить изменения
            </button>
        </div>

    </form>

    <div class="info-tip">
        <div class="tip-icon"><i class="bi bi-info-circle"></i></div>
        <div class="tip-content">
            <strong>Примечание:</strong> Расписание сохраняется полностью.
            Для каждого рабочего дня укажите время начала и окончания работы.
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
<style>
.avatar-upload-row { display: flex; align-items: center; gap: 1.5rem; margin-bottom: .5rem; }
.avatar-preview-wrap { position: relative; flex-shrink: 0; }
.avatar-preview {
    width: 96px; height: 96px; border-radius: 50%; object-fit: cover;
    border: 3px solid var(--border-color, #e5e7eb); display: block; transition: border-color .2s;
}
.avatar-preview-wrap:hover .avatar-preview { border-color: var(--primary, #6366f1); }
.avatar-edit-btn {
    position: absolute; bottom: 2px; right: 2px; width: 28px; height: 28px;
    border-radius: 50%; background: var(--primary, #6366f1); color: #fff;
    display: flex; align-items: center; justify-content: center; font-size: .75rem;
    cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .15s;
}
.avatar-edit-btn:hover { transform: scale(1.1); }
.avatar-input-hidden { display: none; }
.avatar-upload-info { display: flex; flex-direction: column; gap: .25rem; }
.avatar-hint     { font-weight: 600; font-size: .9rem; margin: 0; }
.avatar-hint-sub { font-size: .78rem; color: #9ca3af; margin: 0; }

/* Schedule */
.schedule-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem; margin-top: 1rem;
}
.schedule-day {
    border: 2px solid var(--border-color, #e5e7eb);
    border-radius: 12px; padding: 1rem;
    transition: border-color .2s, box-shadow .2s;
}
.schedule-day--active {
    border-color: var(--primary, #6366f1);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary, #6366f1) 12%, transparent);
}
.schedule-day-header { display: flex; align-items: center; gap: .75rem; margin-bottom: .75rem; }
.day-name { font-weight: 600; font-size: .9rem; }

.day-toggle { position: relative; display: inline-flex; cursor: pointer; }
.day-toggle__input { opacity: 0; width: 0; height: 0; position: absolute; }
.day-toggle__slider {
    width: 40px; height: 22px; background: #d1d5db;
    border-radius: 99px; transition: background .2s; position: relative;
}
.day-toggle__slider::after {
    content: ''; position: absolute; top: 3px; left: 3px;
    width: 16px; height: 16px; border-radius: 50%; background: #fff; transition: transform .2s;
}
.day-toggle__input:checked + .day-toggle__slider { background: var(--primary, #6366f1); }
.day-toggle__input:checked + .day-toggle__slider::after { transform: translateX(18px); }

.time-range { margin-top: .25rem; }
.time-range-row { display: flex; align-items: center; gap: .4rem; }
.time-range-label { font-size: .75rem; font-weight: 600; color: #9ca3af; white-space: nowrap; }
.form-control--sm { padding: .3rem .6rem; font-size: .85rem; flex: 1; min-width: 0; }

/* Services */
.services-search-wrap { position: relative; }
.services-search-wrap i { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); color: #9ca3af; }
.services-search-wrap .form-control { padding-left: 2.25rem; }

.services-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: .75rem; margin-top: .75rem; max-height: 480px; overflow-y: auto; padding-right: .25rem;
}
.service-chip {
    display: flex; align-items: center; gap: .75rem;
    border: 2px solid var(--border-color, #e5e7eb); border-radius: 12px;
    padding: .75rem 1rem; cursor: pointer; transition: border-color .2s, background .2s; user-select: none;
}
.service-chip:hover { border-color: var(--primary, #6366f1); }
.service-chip--selected {
    border-color: var(--primary, #6366f1);
    background: color-mix(in srgb, var(--primary, #6366f1) 7%, transparent);
}
.service-chip__input { display: none; }
.service-chip__icon {
    width: 36px; height: 36px; border-radius: 8px;
    background: var(--primary-light, #eef2ff);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: var(--primary, #6366f1); flex-shrink: 0;
}
.service-chip__info { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.service-chip__name { font-weight: 600; font-size: .88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.service-chip__meta { font-size: .75rem; color: #9ca3af; }
.service-chip__check {
    width: 22px; height: 22px; border-radius: 50%; background: var(--primary, #6366f1); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; opacity: 0; transform: scale(.5); transition: opacity .2s, transform .2s; flex-shrink: 0;
}
.service-chip--selected .service-chip__check { opacity: 1; transform: scale(1); }
.services-selected-count { margin-top: .75rem; font-size: .85rem; color: #6b7280; }

.mt-2 { margin-top: .5rem; }
.mt-3 { margin-top: 1rem; }
.d-none { display: none !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Аватар: превью
    document.getElementById('avatar').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            alert('Файл слишком большой. Максимум 2 МБ.');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
        reader.readAsDataURL(file);
    });

    // Расписание: toggle дня
    document.querySelectorAll('.day-toggle__input').forEach(toggle => {
        toggle.addEventListener('change', function () {
            const day      = this.dataset.day;
            const rangeDiv = document.getElementById(`slots-${day}`);
            const card     = this.closest('.schedule-day');
            const fields = rangeDiv.querySelectorAll('input[type=time], select');

            if (this.checked) {
                rangeDiv.classList.remove('d-none');
                card.classList.add('schedule-day--active');
                fields.forEach(i => i.disabled = false);
            } else {
                rangeDiv.classList.add('d-none');
                card.classList.remove('schedule-day--active');
                fields.forEach(i => i.disabled = true);
            }
        });
    });

    // Валидация при сабмите
    document.getElementById('masterForm').addEventListener('submit', function (e) {
        let hasError = false;

        document.querySelectorAll('.day-toggle__input:checked').forEach(toggle => {
            const rangeDiv   = document.getElementById(`slots-${toggle.dataset.day}`);
            const [start, end] = rangeDiv.querySelectorAll('input[type=time]');

            const startOk = start.value >= '08:00' && start.value <= '22:00';
            const endOk   = end.value   >= '08:00' && end.value   <= '22:00';
            const orderOk = start.value < end.value;

            start.classList.toggle('is-invalid', !startOk);
            end.classList.toggle('is-invalid', !endOk || !orderOk);

            if (!startOk || !endOk || !orderOk) hasError = true;
        });

        if (hasError) {
            e.preventDefault();
            alert('Проверьте время: диапазон 08:00–22:00, начало должно быть раньше конца.');
        }
    });

    // Услуги: chip toggle
    const selectedCountEl = document.getElementById('selectedCount');
    const updateCount = () => {
        selectedCountEl.textContent = document.querySelectorAll('.service-chip__input:checked').length;
    };

    document.querySelectorAll('.service-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            const input = this.querySelector('.service-chip__input');
            input.checked = !input.checked;
            this.classList.toggle('service-chip--selected', input.checked);
            updateCount();
        });
    });

    // Услуги: поиск
    document.getElementById('servicesSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.service-chip').forEach(chip => {
            chip.style.display = chip.dataset.serviceName.includes(q) ? '' : 'none';
        });
    });

});
</script>
@endpush