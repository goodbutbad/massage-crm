@extends('admin.layout')

@section('title', 'Создать уровень сложности')

@section('content')
<div class="create-user-container">

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <a href="{{ route('admin.service-difficulties.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i>
            Уровни сложности
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Создание уровня</span>
    </div>

    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-icon">
            <i class="bi bi-speedometer2"></i>
        </div>
        <div class="header-content">
            <h1 class="page-title">Создать уровень сложности</h1>
            <p class="page-subtitle">
                Заполните форму для добавления нового уровня сложности услуги
            </p>
        </div>
    </div>

    <!-- Карточка с формой -->
    <div class="form-card">
        <form action="{{ route('admin.service-difficulties.store') }}" method="POST" class="create-form">
            @csrf

            <!-- Основная информация -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div class="section-title">
                        <h3>Основная информация</h3>
                        <p>Данные уровня сложности</p>
                    </div>
                </div>

                <!-- Ярлык (slug) -->
                <div class="form-group">
                    <label for="slug" class="form-label required">
                        <i class="bi bi-code-slash"></i>
                        Ярлык (slug)
                    </label>
                    <input type="text"
                           class="form-control @error('slug') is-invalid @enderror"
                           id="slug"
                           name="slug"
                           value="{{ old('slug') }}"
                           placeholder="easy, medium, hard (латиница, без пробелов)"
                           required>

                    @error('slug')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Название -->
                <div class="form-group">
                    <label for="label" class="form-label required">
                        <i class="bi bi-pencil"></i>
                        Название уровня
                    </label>
                    <input type="text"
                           class="form-control @error('label') is-invalid @enderror"
                           id="label"
                           name="label"
                           value="{{ old('label') }}"
                           placeholder="Легкая, Средняя, Сложная"
                           required>

                    @error('label')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Иконка -->
                <div class="form-group">
                    <label for="icon" class="form-label">
                        <i class="bi bi-emoji-smile"></i>
                        Иконка (Bootstrap Icons класс)
                    </label>
                    <input type="text"
                           class="form-control @error('icon') is-invalid @enderror"
                           id="icon"
                           name="icon"
                           value="{{ old('icon') }}"
                           placeholder="Например: bi bi-star, bi bi-lightning"
                           >

                    @error('icon')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                    <div class="form-hint">
                        <i class="bi bi-lightbulb"></i>
                        Примеры: <code>bi bi-star</code>, <code>bi bi-lightning</code>, <code>bi bi-check-circle</code>
                    </div>
                </div>

                <!-- CSS класс -->
                <div class="form-group">
                    <label for="css_class" class="form-label">
                        <i class="bi bi-palette"></i>
                        CSS класс для стилизации
                    </label>
                    <input type="text"
                           class="form-control @error('css_class') is-invalid @enderror"
                           id="css_class"
                           name="css_class"
                           value="{{ old('css_class') }}"
                           placeholder="difficulty-easy, difficulty-hard"
                           >

                    @error('css_class')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Порядок сортировки -->
                <div class="form-group">
                    <label for="sort_order" class="form-label">
                        <i class="bi bi-sort-numeric-up"></i>
                        Порядок сортировки
                    </label>
                    <input type="number"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           id="sort_order"
                           name="sort_order"
                           value="{{ old('sort_order', 0) }}"
                           min="0"
                           >

                    @error('sort_order')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                    <div class="form-hint">
                        Меньшие числа выше в списке
                    </div>
                </div>
            </div>

            <!-- Кнопки -->
            <div class="form-actions">
                <a href="{{ route('admin.service-difficulties.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i>
                    Отмена
                </a>
                <button type="submit" class="btn-create">
                    <i class="bi bi-plus-lg"></i>
                    Создать уровень
                </button>
            </div>
        </form>
    </div>

    <!-- Подсказка -->
    <div class="info-tip">
        <div class="tip-icon">
            <i class="bi bi-lightbulb"></i>
        </div>
        <div class="tip-content">
            <strong>Совет:</strong> Используйте понятные ярлыки (slug) на английском языке. Иконки берутся из Bootstrap Icons.
        </div>
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush
