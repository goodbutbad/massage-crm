@extends('layouts.main')

@section('title', 'Главная')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/card-animation.js') }}"></script>
@endpush

@section('content')
    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container hero-container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">
                        Профессиональный массаж
                        с умным CRM
                    </h1>
                    <p class="hero-text">
                        Онлайн-запись, управление клиентами и расписанием —
                        всё в одном месте. Создано специально для массажных салонов.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('services.index') }}" class="btn btn-custom-green btn-lg">
                            <i class="bi bi-calendar-plus me-2"></i>
                            Записаться онлайн
                        </a>
                        <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-play-circle me-2"></i>
                            Смотреть видео
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-image-container">
                        <div class="floating-elements">
                            <div class="floating-element"></div>
                            <div class="floating-element"></div>
                            <div class="floating-element"></div>
                        </div>
                        <div class="hero-image">
                            <div class="hero-image-inner">
                                <i class="bi bi-heart-pulse hero-image-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-container">
                            <div class="feature-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                        </div>
                        <h5>Умная онлайн-запись</h5>
                        <p>Клиенты выбирают удобное время сами. Автоматическое подтверждение и напоминания.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-container">
                            <div class="feature-icon">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                        <h5>База клиентов</h5>
                        <p>История посещений, предпочтения и заметки для персонализированного подхода к каждому.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon-container">
                            <div class="feature-icon">
                                <i class="bi bi-award"></i>
                            </div>
                        </div>
                        <h5>Опытные специалисты</h5>
                        <p>Сертифицированные мастера с медицинским образованием и индивидуальным подходом.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Готовы упростить работу салона?</h2>
                <p class="cta-text">
                    Современный CRM создан специально для массажных и SPA-салонов.
                </p>
                <a href="{{ route('services.index') }}" class="cta-button">
                    Исследовать
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
@endsection