@extends('client.profile.layout')

@section('title', 'Настройки профиля')

@section('content')
<div class="settings-container">
    @if(session('success'))
        <div class="alert-success-custom">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif
        
    <div class="settings-header">
        <div class="settings-icon">
            <i class="bi bi-gear"></i>
        </div>
        <div class="settings-title-wrapper">
            <h2 class="settings-title">Настройки профиля</h2>
            <p class="settings-subtitle">Управляйте вашими личными данными</p>
        </div>
    </div>

    <div class="settings-card">
        <form method="POST" action="{{ route('profile.updateSettings') }}" class="settings-form">
            @csrf
            @method('PATCH')

            <div class="form-sections">
                <!-- Основная информация -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="bi bi-person-badge"></i>
                        <h3>Основная информация</h3>
                    </div>
                    
                    <div class="form-grid">
                        <!-- Имя -->
                        <div class="form-group">
                            <label class="form-label" for="first_name">
                                <i class="bi bi-person"></i>
                                Имя
                            </label>
                            <input type="text" 
                                   class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" 
                                   name="first_name"
                                   value="{{ old('first_name', Auth::user()->first_name) }}"
                                   placeholder="Введите ваше имя">
                            @error('first_name')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Фамилия -->
                        <div class="form-group">
                            <label class="form-label" for="last_name">
                                <i class="bi bi-person"></i>
                                Фамилия
                            </label>
                            <input type="text" 
                                   class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" 
                                   name="last_name"
                                   value="{{ old('last_name', Auth::user()->last_name) }}"
                                   placeholder="Введите вашу фамилию">
                            @error('last_name')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Учетные данные -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="bi bi-shield-lock"></i>
                        <h3>Учетные данные</h3>
                    </div>

                    <div class="form-grid">
                        <!-- Имя пользователя -->
                        <div class="form-group">
                            <label class="form-label" for="username">
                                <i class="bi bi-at"></i>
                                Имя пользователя
                            </label>
                            <input type="text" 
                                   class="form-control @error('username') is-invalid @enderror" 
                                   id="username" 
                                   name="username"
                                   value="{{ old('username', Auth::user()->username) }}"
                                   placeholder="@username">
                            @error('username')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="bi bi-envelope"></i>
                                Email
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email"
                                   value="{{ old('email', Auth::user()->email) }}"
                                   placeholder="example@email.com">
                            @error('email')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                </div>

                <!-- Контактная информация -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="bi bi-telephone"></i>
                        <h3>Контактная информация</h3>
                    </div>

                    <!-- Телефон -->
                    <div class="form-group full-width">
                        <label class="form-label" for="phone_number">
                            <i class="bi bi-phone"></i>
                            Номер телефона
                        </label>
                        <input type="tel" 
                               class="form-control @error('phone_number') is-invalid @enderror" 
                               id="phone_number" 
                               name="phone_number"
                               value="{{ old('phone_number', Auth::user()->phone_number) }}"
                               placeholder="+7 (999) 123-45-67">
                        @error('phone_number')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">
                            <i class="bi bi-info-circle"></i>
                            Номер будет использоваться для SMS-уведомлений
                        </div>
                    </div>
                </div>

                <!-- Информация о безопасности -->
                <div class="form-section security-info">
                    <div class="security-badge">
                        <i class="bi bi-shield-check"></i>
                        <span>Ваши данные защищены</span>
                    </div>
                    <p class="security-text">
                        Все изменения вступают в силу сразу после сохранения. 
                    </p>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('profile') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i>
                    Отмена
                </a>
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i>
                    Сохранить изменения
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile/index.css') }}">
@endpush