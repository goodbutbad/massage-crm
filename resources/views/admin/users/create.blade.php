@extends('admin.layout')

@section('title', 'Создать пользователя')

@section('content')
<div class="create-user-container">
    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <a href="{{ route('admin.users.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i>
            Пользователи
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Создание пользователя</span>
    </div>

    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-icon">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <div class="header-content">
            <h1 class="page-title">Создать пользователя</h1>
            <p class="page-subtitle">Заполните форму для добавления нового пользователя в систему</p>
        </div>
    </div>

    <!-- Карточка с формой -->
    <div class="form-card">
        <form action="{{ route('admin.users.store') }}" method="POST" class="create-form">
            @csrf

            <!-- Основная информация -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="section-title">
                        <h3>Основная информация</h3>
                        <p>Личные данные пользователя</p>
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Имя -->
                    <div class="form-group">
                        <label for="first_name" class="form-label required">
                            <i class="bi bi-person"></i>
                            Имя
                        </label>
                        <input type="text" 
                               class="form-control @error('first_name') is-invalid @enderror" 
                               id="first_name" 
                               name="first_name" 
                               value="{{ old('first_name') }}"
                               placeholder="Введите имя"
                               required>
                        @error('first_name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Фамилия -->
                    <div class="form-group">
                        <label for="last_name" class="form-label required">
                            <i class="bi bi-person"></i>
                            Фамилия
                        </label>
                        <input type="text" 
                               class="form-control @error('last_name') is-invalid @enderror" 
                               id="last_name" 
                               name="last_name" 
                               value="{{ old('last_name') }}"
                               placeholder="Введите фамилию"
                               required>
                        @error('last_name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Учетные данные -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="section-title">
                        <h3>Учетные данные</h3>
                        <p>Данные для входа в систему</p>
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Имя пользователя -->
                    <div class="form-group">
                        <label for="username" class="form-label required">
                            <i class="bi bi-at"></i>
                            Имя пользователя
                        </label>
                        <input type="text" 
                               class="form-control @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}"
                               placeholder="@username"
                               required>
                        @error('username')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label required">
                            <i class="bi bi-envelope"></i>
                            Email
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="example@email.com"
                               required>
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Пароль -->
                    <div class="form-group">
                        <label for="password" class="form-label required">
                            <i class="bi bi-key"></i>
                            Пароль
                        </label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Минимум 8 символов"
                               required>
                        @error('password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Подтверждение пароля -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label required">
                            <i class="bi bi-key-fill"></i>
                            Подтверждение пароля
                        </label>
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               placeholder="Повторите пароль"
                               required>
                    </div>
                </div>
            </div>

            <!-- Контактная информация -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div class="section-title">
                        <h3>Контактная информация</h3>
                        <p>Данные для связи</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone_number" class="form-label">
                        <i class="bi bi-phone"></i>
                        Номер телефона
                    </label>
                    <input type="tel" 
                           class="form-control @error('phone_number') is-invalid @enderror" 
                           id="phone_number" 
                           name="phone_number" 
                           value="{{ old('phone_number') }}"
                           placeholder="+7 (999) 123-45-67">
                    <div class="form-hint">
                        <i class="bi bi-info-circle"></i>
                        Формат: +7 (999) 123-45-67
                    </div>
                    @error('phone_number')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

         
        


            <!-- Кнопки действий -->
            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i>
                    Отмена
                </a>
                <button type="submit" class="btn-create">
                    <i class="bi bi-person-plus"></i>
                    Создать пользователя
                </button>
            </div>
        </form>
    </div>

    <!-- Подсказка по паролю (информационный блок) -->
    <div class="info-tip">
        <div class="tip-icon">
            <i class="bi bi-lightbulb"></i>
        </div>
        <div class="tip-content">
            <strong>Совет:</strong> Используйте надежный пароль минимум из 8 символов, содержащий буквы разного регистра и цифры.
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush