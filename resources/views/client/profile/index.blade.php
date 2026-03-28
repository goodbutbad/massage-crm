@extends('client.profile.layout')

@section('title', 'Профиль')

@section('content')

@section('content')
<div class="container py-5">
    <div class="row mb-4">

        {{-- BREAD CRUMBS --}}
        <div class="breadcrumb-row">
        <a href="{{ route('home') }}">Главная</a>
        <i class="bi bi-chevron-right"></i>
        <span>Профиль</span>
    </div>

        <div class="col-12">
            <div class="welcome-card">
                <h1 class="welcome-title">
                    Добро пожаловать, 
                    <span class="user-name">{{ Auth::user()->first_name }}</span>!
                </h1>
                <p class="welcome-text">
                    Здесь вы можете просматривать свои данные и историю посещений.
                </p>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">Предстоящие записи</span>
                                    <span class="stat-value">
                        {{ $upcoming ?: 'Нет' }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">Всего посещений</span>
                    <span class="stat-value"> {{ $completed ?: 'Нет' }}</span>
                </div>
            </div>
        </div>
        {{-- <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-star"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">Любимый массаж</span>
                    <span class="stat-value">Классический</span>
                </div>
            </div>
        </div> --}}
    </div>

    <div class="row g-4">

        <!-- Личные данные -->
        <div class="col-lg-4">
            <div class="profile-card h-100">
                <div class="card-header-custom">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h5 class="card-title mb-0">Личные данные</h5>
                    </div>

                    <!-- Переход в settings -->
                    <a href="{{ route('client.profile.settings') }}"  class="edit-link">
                        <i class="bi bi-gear"></i>
                        <span>Настройки</span>
                    </a>
                </div>
                
                <div class="profile-info">

                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-person"></i> Имя
                        </span>
                        <span class="info-value">
                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-at"></i> Username
                        </span>
                        <span class="info-value">
                            {{ Auth::user()->username }}
                        </span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-envelope"></i> Email
                        </span>
                        <span class="info-value">
                            {{ Auth::user()->email }}
                        </span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-phone"></i> Телефон
                        </span>
                        <span class="info-value">
                            {{ Auth::user()->phone_number ?? 'Не указан' }}
                        </span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-shield-check"></i> Роль
                        </span>
                        <span class="info-value">
                            <span class="role-badge">
                                {{ Auth::user()->role === 'admin' ? 'Администратор' : 'Клиент' }}
                            </span>
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="bi bi-calendar"></i> На сайте с
                        </span>
                        <span class="info-value">
                            {{ Auth::user()->created_at->format('d.m.Y') }}
                        </span>
                    </div>

                </div>
            </div>
        </div>

        <!-- История записей -->
        <div class="col-lg-8">
            <div class="profile-card">
                <div class="card-header-custom">
                    <div class="d-flex align-items-center">
                        <div class="header-icon">
                            <i class="bi bi-calendar2-week"></i>
                        </div>
                        <h5 class="card-title mb-0">История записей</h5>
                    </div>

                    <a  class="view-all-link">
                        Все записи
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="appointments-list">

                    {{-- @php
                        $appointments = [
                            ['date' => '15 марта 2024','time'=>'14:00','service'=>'Классический массаж','master'=>'Елена Петрова','status'=>'completed','status_text'=>'Завершено'],
                            ['date' => '20 марта 2024','time'=>'10:00','service'=>'Спортивный массаж','master'=>'Дмитрий Иванов','status'=>'upcoming','status_text'=>'Предстоит'],
                        ];
                    @endphp --}}

                    @forelse(Auth::user()->appointments as $appointment)
    <div class="appointment-item">
        <div class="appointment-datetime">
            <span class="appointment-date">
                {{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('d F Y') }}
            </span>
            <span class="appointment-time">
                {{ substr($appointment->time, 0, 5) }}
            </span>
        </div>

        <div class="appointment-details">
            <div class="appointment-service">{{ $appointment->service->name }}</div>
            <div class="appointment-master">
                <i class="bi bi-person-workspace"></i>
                {{ $appointment->master->full_name }}
            </div>
        </div>

                <div class="appointment-status">
            <span class="status-badge status-{{ $appointment->status_class }}">
                {{ $appointment->status_label }}
            </span>
        </div>
    </div>
@empty
    <div class="empty-appointments">
        <i class="bi bi-calendar-x"></i>
        <p>Записей пока нет</p>
    </div>
@endforelse

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('services.index') }}" class="btn-book">
                        <i class="bi bi-plus-circle"></i>
                        Записаться на массаж
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile/index.css') }}">
<style>

</style>
@endpush
