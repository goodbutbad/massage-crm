@extends('admin.layout')

@section('title', 'Управление категориями')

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
                <i class="bi bi-tags-fill"></i>
                Категории
            </h1>
            {{-- <span class="total-count">Всего: {{ $categories->total() }}</span> --}}
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn-create">
                <i class="bi bi-plus-lg"></i>
                Добавить категорию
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
                        <th>Статус</th>
                        <th class="col-actions">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr>
                            <td>
                                <span class="user-id">
                                    #{{ $categories->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                {{ $category->name }}
                            </td>

                            <td>
                                @if($category->is_active)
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
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="action-btn edit-btn"
                                       title="Редактировать">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" 
                                          method="POST" 
                                          class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="action-btn delete-btn"
                                                onclick="return confirm('Удалить категорию {{ $category->name }}?')"
                                                title="Удалить">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <div class="empty-state-content">
                                    <i class="bi bi-tags"></i>
                                    <h3>Категорий пока нет</h3>
                                    <p>Добавьте первую категорию</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn-create">
                                        <i class="bi bi-plus-lg"></i>
                                        Добавить категорию
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush