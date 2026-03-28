@extends('admin.layout')

@section('title', 'Редактировать услугу')

@section('content')
<div class="create-user-container">

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <a href="{{ route('admin.services.index') }}" class="breadcrumb-link">
            <i class="bi bi-arrow-left"></i>
            Услуги
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Редактирование услуги</span>
    </div>

    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div class="header-content">
            <h1 class="page-title">Редактировать услугу</h1>
            <p class="page-subtitle">
                Измените данные услуги
            </p>
        </div>
    </div>

    <!-- Карточка -->
    <div class="form-card">
        <form action="{{ route('admin.services.update', $service) }}" 
              method="POST" 
              class="create-form">
            @csrf
            @method('PATCH')

            <!-- Основная информация -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div class="section-title">
                        <h3>Основная информация</h3>
                        <p>Данные услуги</p>
                    </div>
                </div>

                <!-- Категория -->
                <div class="form-group">
                    <label for="category_id" class="form-label required">
                        <i class="bi bi-tags"></i>
                        Категория
                    </label>
                    <select class="form-control @error('category_id') is-invalid @enderror"
                            id="category_id"
                            name="category_id"
                            required>
                        <option value="">Выберите категорию</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Название -->
                <div class="form-group">
                    <label for="name" class="form-label required">
                        <i class="bi bi-pencil"></i>
                        Название услуги
                    </label>
                    <input type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           id="name"
                           name="name"
                           value="{{ old('name', $service->name) }}"
                           placeholder="Введите название услуги"
                           required>

                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Описание -->
                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="bi bi-file-text"></i>
                        Описание
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description"
                              name="description"
                              rows="4"
                              placeholder="Описание услуги">{{ old('description', $service->description) }}</textarea>

                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Детали -->
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <div class="section-title">
                        <h3>Детали услуги</h3>
                        <p>Цена, длительность, сложность</p>
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Иконка -->
                    <div class="form-group">
                        <label for="icon" class="form-label">
                            <i class="bi bi-emoji-smile"></i>
                            Иконка (Bootstrap Icons)
                        </label>
                        <input type="text"
                               class="form-control @error('icon') is-invalid @enderror"
                               id="icon"
                               name="icon"
                               value="{{ old('icon', $service->icon) }}"
                               placeholder="bi bi-heart"
                               >

                        @if($service->icon)
                            <div class="form-hint">
                                Текущая иконка: <i class="{{ $service->icon }}"></i>
                            </div>
                        @endif

                        @error('icon')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Уровень сложности -->
                    <div class="form-group">
                        <label for="difficulty_id" class="form-label">
                            <i class="bi bi-speedometer2"></i>
                            Уровень сложности
                        </label>
                        <select class="form-control @error('difficulty_id') is-invalid @enderror"
                                id="difficulty_id"
                                name="difficulty_id">
                            <option value="">Не указан</option>
                            @foreach($difficulties as $difficulty)
                                <option value="{{ $difficulty->id }}" {{ old('difficulty_id', $service->difficulty_id) == $difficulty->id ? 'selected' : '' }}>
                                    {{ $difficulty->label }}
                                </option>
                            @endforeach
                        </select>

                        @error('difficulty_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Цена -->
                    <div class="form-group">
                        <label for="price" class="form-label required">
                            <i class="bi bi-currency-exchange"></i>
                            Цена (₽)
                        </label>
                        <input type="number"
                               class="form-control @error('price') is-invalid @enderror"
                               id="price"
                               name="price"
                               value="{{ old('price', $service->price) }}"
                               placeholder="0"
                               min="0"
                               step="0.01"
                               required>

                        @error('price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Оригинальная цена -->
                    <div class="form-group">
                        <label for="original_price" class="form-label">
                            <i class="bi bi-tag"></i>
                            Оригинальная цена (для скидок)
                        </label>
                        <input type="number"
                               class="form-control @error('original_price') is-invalid @enderror"
                               id="original_price"
                               name="original_price"
                               value="{{ old('original_price', $service->original_price) }}"
                               placeholder="0"
                               min="0"
                               step="0.01"
                               >

                        @error('original_price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Длительность -->
                    <div class="form-group">
                        <label for="duration" class="form-label">
                            <i class="bi bi-hourglass"></i>
                            Длительность (минуты)
                        </label>
                        <input type="number"
                               class="form-control @error('duration') is-invalid @enderror"
                               id="duration"
                               name="duration"
                               value="{{ old('duration', $service->duration) }}"
                               placeholder="60"
                               min="1"
                               >

                        @error('duration')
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
                               value="{{ old('sort_order', $service->sort_order) }}"
                               min="0"
                               >

                        @error('sort_order')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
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
                                   {{ old('is_active', $service->is_active) == 1 ? 'checked' : '' }}>
                            Активна
                        </label>

                        <label>
                            <input type="radio" 
                                   name="is_active" 
                                   value="0"
                                   {{ old('is_active', $service->is_active) == 0 ? 'checked' : '' }}>
                            Неактивна
                        </label>
                    </div>

                    @error('is_active')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Служебная информация -->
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
                        {{ $service->created_at->format('d.m.Y H:i') }}
                    </div>
                </div>

                @if($service->updated_at)
                <div class="form-group">
                    <label class="form-label">
                        Последнее обновление
                    </label>
                    <div class="info-field">
                        {{ $service->updated_at->format('d.m.Y H:i') }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Кнопки -->
            <div class="form-actions">
                <a href="{{ route('admin.services.index') }}" class="btn-cancel">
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

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush
