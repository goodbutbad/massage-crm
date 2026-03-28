@extends('admin.layout')

@section('title', 'Управление услугами')

@section('content')
<div class="users-container">
    @if(session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="page-header">
        <div class="header-left">
            <h1 class="page-title">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Услуги
            </h1>
            <span class="total-count">Всего: {{ count($services) }}</span>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.services.create') }}" class="btn-create">
                <i class="bi bi-plus-lg"></i>
                Добавить услугу
            </a>
        </div>
    </div>

    <!-- Таблица -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th class="col-id">№</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Сложность</th>
                        <th>Цена</th>
                        <th>Длительность</th>
                        <th>Статус</th>
                        <th class="col-actions">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $index => $service)
                        <tr>
                            <td>
                                <span class="user-id">
                                    #{{ $services->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if($service->icon)
                                        <i class="{{ $service->icon }}" style="font-size: 1.2rem; color: var(--primary-green);"></i>
                                    @endif
                                    <span>{{ $service->name }}</span>
                                </div>
                            </td>

                            <td>
                                <span style="background: var(--light-green); color: var(--primary-green); padding: 4px 10px; border-radius: 8px; font-size: 0.85rem;">
                                    {{ $service->category->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                @if($service->difficulty)
                                    <span title="{{ $service->difficulty->label }}">
                                        <i class="{{ $service->difficulty->icon }}"></i>
                                        {{ $service->difficulty->label }}
                                    </span>
                                @else
                                    <span style="color: #999;">—</span>
                                @endif
                            </td>

                            <td>
                                <strong style="font-size: 0.80rem;">{{ number_format($service->price, 0, '.', ' ') }}₽</strong>
                                @if($service->original_price)
                                    <br>
                                    <span style="color: #999; text-decoration: line-through; font-size: 0.85rem;">
                                        {{ number_format($service->original_price, 0, '.', ' ') }}₽
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($service->duration)
                                    {{ $service->duration }} мин
                                @else
                                    <span style="color: #999;">—</span>
                                @endif
                            </td>

                            <td>
                                @if($service->is_active)
                                    <span class="role-badge" style="background:#DCFCE7;color:#15803D;">
                                        Активна
                                    </span>
                                @else
                                    <span class="role-badge" style="background:#FEE2E2;color:#B91C1C;">
                                        Неактивна
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.services.edit', $service) }}" 
                                       class="action-btn edit-btn"
                                       title="Редактировать">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service) }}" 
                                          method="POST" 
                                          class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="action-btn delete-btn"
                                                onclick="return confirm('Удалить услугу {{ $service->name }}?')"
                                                title="Удалить">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <div class="empty-state-content">
                                    <i class="bi bi-grid-3x3-gap-fill"></i>
                                    <h3>Услуг пока нет</h3>
                                    <p>Добавьте первую услугу</p>
                                    <a href="{{ route('admin.services.create') }}" class="btn-create">
                                        <i class="bi bi-plus-lg"></i>
                                        Добавить услугу
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Пагинация -->
        @if($services->hasPages())
            <div class="pagination-wrapper">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush
