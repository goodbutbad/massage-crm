@extends('admin.layout')

@section('title', 'Создать категорию')

@section('content')
<div class="create-user-container">

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <a href="{{ route('admin.categories.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i>
            Категории
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Создание категории</span>
    </div>

    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-icon">
            <i class="bi bi-tags-fill"></i>
        </div>
        <div class="header-content">
            <h1 class="page-title">Создать категорию</h1>
            <p class="page-subtitle">
                Заполните форму для добавления новой категории
            </p>
        </div>
    </div>

    <!-- Карточка с формой -->
    <div class="form-card">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="create-form">
            @csrf

            <!-- Основная информация -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-tag"></i>
                    </div>
                    <div class="section-title">
                        <h3>Основная информация</h3>
                        <p>Данные категории</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name" class="form-label required">
                        <i class="bi bi-pencil"></i>
                        Название категории
                    </label>
                    <input type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Введите название категории"
                           required>

                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Статус -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-toggle-on"></i>
                        Статус
                    </label>

                    <div style="margin-top: 8px;">
                        <label style="margin-right: 20px;">
                            <input type="radio" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', 1) == 1 ? 'checked' : '' }}>
                            Активна
                        </label>

                        <label>
                            <input type="radio" 
                                   name="is_active" 
                                   value="0"
                                   {{ old('is_active') == 0 ? 'checked' : '' }}>
                            Неактивна
                        </label>
                    </div>

                    @error('is_active')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Кнопки -->
            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i>
                    Отмена
                </a>
                <button type="submit" class="btn-create">
                    <i class="bi bi-plus-lg"></i>
                    Создать категорию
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
            <strong>Совет:</strong> Неактивные категории не будут отображаться пользователям на сайте.
        </div>
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush