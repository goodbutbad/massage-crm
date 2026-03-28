@extends('admin.layout')

@section('title', 'Управление уровнями сложности')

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
                <i class="bi bi-speedometer2"></i>
                Уровни сложности
            </h1>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.service-difficulties.create') }}" class="btn-create">
                <i class="bi bi-plus-lg"></i>
                Добавить уровень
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
                        <th>Ярлык</th>
                        <th>Название</th>
                        <th>Иконка</th>
                        <th>CSS класс</th>
                        <th>Порядок</th>
                        <th class="col-actions">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($difficulties as $index => $difficulty)
                        <tr>
                            <td>
                                <span class="user-id">
                                    #{{ $difficulties->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <code>{{ $difficulty->slug }}</code>
                            </td>

                            <td>
                                {{ $difficulty->label }}
                            </td>

                            <td>
                                <span title="{{ $difficulty->icon }}">
                                    <i class="{{ $difficulty->icon }}"></i>
                                </span>
                            </td>

                            <td>
                                @if($difficulty->css_class)
                                    <code style="font-size: 0.85rem;">{{ $difficulty->css_class }}</code>
                                @else
                                    <span style="color: #999;">—</span>
                                @endif
                            </td>

                            <td>
                                {{ $difficulty->sort_order ?? '—' }}
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.service-difficulties.edit', $difficulty) }}" 
                                       class="action-btn edit-btn"
                                       title="Редактировать">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.service-difficulties.destroy', $difficulty) }}" 
                                          method="POST" 
                                          class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="action-btn delete-btn"
                                                onclick="return confirm('Удалить уровень {{ $difficulty->label }}?')"
                                                title="Удалить">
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
                                    <i class="bi bi-speedometer2"></i>
                                    <h3>Уровней сложности пока нет</h3>
                                    <p>Добавьте первый уровень</p>
                                    <a href="{{ route('admin.service-difficulties.create') }}" class="btn-create">
                                        <i class="bi bi-plus-lg"></i>
                                        Добавить уровень
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Пагинация -->
        @if($difficulties->hasPages())
            <div class="pagination-wrapper">
                {{ $difficulties->links() }}
            </div>
        @endif

          <div class="info-tip">
        <div class="tip-icon">
            <i class="bi bi-info-circle"></i>
        </div>
        <div class="tip-content">
            <strong>Внимание:</strong> Удаление уровня сложности может повлиять на связанные услуги. Убедитесь, что ни одна услуга не использует этот уровень перед удалением.
        </div>
    </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}">
@endpush
