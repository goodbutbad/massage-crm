@extends('admin.layout')

@section('title', 'Редактировать категорию')

@section('content')
<div class="create-user-container">

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <a href="{{ route('admin.categories.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i>
            Категории
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Редактирование категории</span>
    </div>

    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div class="header-content">
            <h1 class="page-title">Редактировать категорию</h1>
            <p class="page-subtitle">
                Измените данные категории
            </p>
        </div>
    </div>

    <!-- Карточка -->
    <div class="form-card">
        <form action="{{ route('admin.categories.update', $category) }}" 
              method="POST" 
              class="create-form">
            @csrf
            @method('PATCH')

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

                <!-- Название -->
                <div class="form-group">
                    <label for="name" class="form-label required">
                        <i class="bi bi-pencil"></i>
                        Название категории
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}"
                           placeholder="Введите название"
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

                    <div style="margin-top:8px;">
                        <label style="margin-right:20px;">
                            <input type="radio"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $category->is_active) == 1 ? 'checked' : '' }}>
                            Активна
                        </label>

                        <label>
                            <input type="radio"
                                   name="is_active"
                                   value="0"
                                   {{ old('is_active', $category->is_active) == 0 ? 'checked' : '' }}>
                            Неактивна
                        </label>
                    </div>

                    @error('is_active')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Информационный блок -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <div class="section-title">
                        <h3>Служебная информация</h3>
                        <p>Данные только для просмотра</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Дата создания
                    </label>
                    <div class="info-field">
                        {{ $category->created_at->format('d.m.Y H:i') }}
                    </div>
                </div>

                @if($category->updated_at)
                <div class="form-group">
                    <label class="form-label">
                        Последнее обновление
                    </label>
                    <div class="info-field">
                        {{ $category->updated_at->format('d.m.Y H:i') }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Кнопки -->
            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i>
                    Отмена
                </a>
                <button type="submit" class="btn-update">
                    <i class="bi bi-check-lg"></i>
                    Сохранить изменения
                </button>
            </div>
        </form>
    </div>

    <div class="info-tip">
        <div class="tip-icon">
            <i class="bi bi-info-circle"></i>
        </div>
        <div class="tip-content">
            <strong>Примечание:</strong> Неактивные категории не отображаются пользователям.
        </div>
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush