@extends('admin.layout')

@section('title', 'Управление мастерами')

@section('content')
<div class="users-container">
    @if(session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Header с действиями -->
    <div class="page-header">
        <div class="header-left">
            <h1 class="page-title">
                <i class="bi bi-people-fill"></i>
                Мастера
            </h1>
            <span class="total-count">Всего: {{ $users->total() }}</span>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.masters.create') }}" class="btn-create">
                <i class="bi bi-plus-lg"></i>
                Добавить мастера
            </a>
        </div>
    </div>

    <!-- Карточка с таблицей -->
    <div class="table-card">
        <!-- Фильтры (опционально, можно добавить позже) -->
        {{-- <div class="table-filters">
            <div class="filter-group">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Поиск пользователей..." class="search-input">
                </div>
                <select class="filter-select">
                    <option>Все роли</option>
                    <option>Администратор</option>
                    <option>Клиент</option>
                    <option>Мастер</option>
                </select>
            </div>
        </div> --}}

        <!-- Таблица -->
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th class="col-id">№</th>
                        <th class="col-name">Пользователь</th>
                        <th class="col-username">Username</th>
                        <th class="col-email">Email</th>
                        <th class="col-phone">Телефон</th>
                        <th class="col-role">Роль</th>
                        <th class="col-actions">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="user-row">
                            <td class="col-id">
                                <span class="user-id">#{{$users->firstItem() + $index }}</span>
                            </td>
                            <td class="col-name">
                                <a   href="{{ route('admin.masters.show', $user->id) }}">
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ $user->initials }}
                                    </div>
                                    <div class="user-name">
                                        <span class="full-name">{{ $user->master_fullname }}</span>
                                </a>

                                        @if($user->created_at->isToday())
                                            <span class="new-badge">Новый</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="col-username">
                                <span class="username">@<span>{{ $user->username }}</span></span>
                            </td>
                            <td class="col-email">
                                <span class="email">{{ $user->email }}</span>
                            </td>
                            <td class="col-phone">
                                <span class="phone">{{ $user->phone_number ?? '—' }}</span>
                            </td>
                            <td class="col-role">
                                <span class="role-badge" style="background: #E0F2FE; color: #0284C7;">
                                        <i class="bi bi-person-workspace"></i>
                                    {{ ucfirst($user->role) }}</span>
                                </span>
                            </td>
                            <td class="col-actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.masters.edit', $user) }}" class="action-btn edit-btn" title="Редактировать">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.masters.destroy', $user) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete-btn" title="Удалить" 
                                                onclick="return confirm('Вы уверены, что хотите удалить мастера {{ $user->first_name }} {{ $user->last_name }}?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-state-content">
                                    <i class="bi bi-people"></i>
                                    <h3>Мастеров пока нет</h3>
                                    <p>Начните с добавления первого мастера</p>
                                    <a href="{{ route('admin.masters.create') }}" class="btn-create">
                                        <i class="bi bi-plus-lg"></i>
                                        Добавить мастера 
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Пагинация -->
        @if($users->hasPages())
            <div class="pagination-wrapper">
                {{ $users->links() }}
            </div>
        @endif
    </div>
     <div class="info-tip">
        <div class="tip-icon">
            <i class="bi bi-lightbulb"></i>
        </div>
        <div class="tip-content">
            <strong>Совет:</strong> Более детальное добавление данных для мастера (например, специализация, опыт работы) реализуется через форму редактирования мастера. 
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush