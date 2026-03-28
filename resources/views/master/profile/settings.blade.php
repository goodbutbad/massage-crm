@extends('master.layout')

@section('title', 'Настройки')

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
    --error-red: #EF4444;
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

/* ── CARD ─────────────────────────────────────────────────── */
.settings-card {
    background: var(--card-bg); border: 1px solid var(--border-light);
    border-radius: 18px; overflow: hidden; margin-bottom: 20px;
}
.settings-card__header {
    display: flex; align-items: center; gap: 12px;
    padding: 18px 24px; border-bottom: 1px solid var(--border-light);
    background: var(--surface-light);
}
.settings-card__icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: var(--light-green); color: var(--primary-green);
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.settings-card__title { font-size: 1rem; font-weight: 700; color: var(--text-dark); margin: 0; }
.settings-card__body { padding: 24px; }

/* ── FORM ─────────────────────────────────────────────────── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
@media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }

.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group--full { grid-column: 1 / -1; }

.form-label { font-size: .82rem; font-weight: 700; color: var(--text-dark); }
.form-label span { color: var(--error-red); margin-left: 2px; }

.form-input {
    padding: .6rem .85rem;
    border: 1.5px solid var(--border-light); border-radius: 10px;
    font-size: .9rem; outline: none; transition: var(--transition-quick);
    background: var(--surface-light); color: var(--text-dark);
}
.form-input:focus { border-color: var(--primary-green); background: #fff; }
.form-input.is-invalid { border-color: var(--error-red); }

.form-error { font-size: .78rem; color: var(--error-red); }

/* Flash */
.flash-success {
    display: flex; align-items: center; gap: 10px;
    background: var(--light-green); border: 1px solid var(--primary-green);
    border-radius: 12px; padding: 14px 18px;
    font-size: .88rem; color: var(--dark-green); margin-bottom: 20px;
}

/* Submit */
.form-actions { display: flex; justify-content: flex-end; margin-top: 4px; }
.btn-save {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--primary-green); color: #fff;
    border: none; border-radius: 10px; padding: 11px 28px;
    font-size: .92rem; font-weight: 700; cursor: pointer; transition: var(--transition-quick);
}
.btn-save:hover { background: var(--dark-green); }

/* Info note */
.info-note {
    display: flex; align-items: center; gap: 8px;
    background: #FEF9C3; border: 1px solid #FDE047; border-radius: 10px;
    padding: 12px 16px; font-size: .82rem; color: #713F12; margin-bottom: 20px;
}
.info-note i { flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="master-profile-wrap">

    {{-- Навигация --}}
    <nav class="profile-nav">
        <a href="{{ route('master.profile.index') }}" class="profile-nav__link">
            <i class="bi bi-person-circle"></i> Мой профиль
        </a>
        <a href="{{ route('master.appointments') }}" class="profile-nav__link">
            <i class="bi bi-calendar-check"></i> Записи
        </a>
        <a href="{{ route('master.profile.settings') }}" class="profile-nav__link active">
            <i class="bi bi-gear"></i> Настройки
        </a>
    </nav>

    {{-- Flash --}}
    @if(session('success'))
        <div class="flash-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Личные данные --}}
    <div class="settings-card">
        <div class="settings-card__header">
            <div class="settings-card__icon"><i class="bi bi-person"></i></div>
            <h2 class="settings-card__title">Личные данные</h2>
        </div>
        <div class="settings-card__body">
            <div class="info-note">
                <i class="bi bi-info-circle"></i>
                Фото, биографию и расписание изменяет администратор. Здесь можно обновить только контактные данные.
            </div>

            <form action="{{ route('master.profile.updateSettings') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Имя <span>*</span></label>
                        <input type="text" name="first_name" class="form-input @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $master->first_name) }}" required>
                        @error('first_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Фамилия <span>*</span></label>
                        <input type="text" name="last_name" class="form-input @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $master->last_name) }}" required>
                        @error('last_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Имя пользователя <span>*</span></label>
                        <input type="text" name="username" class="form-input @error('username') is-invalid @enderror"
                               value="{{ old('username', $master->username) }}" required>
                        @error('username')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Телефон <span>*</span></label>
                        <input type="text" name="phone_number" class="form-input @error('phone_number') is-invalid @enderror"
                               value="{{ old('phone_number', $master->phone_number) }}" required>
                        @error('phone_number')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group--full">
                        <label class="form-label">Email <span>*</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $master->email) }}" required>
                        @error('email')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg"></i> Сохранить изменения
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection