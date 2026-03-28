@extends('layouts.main')

@section('title', 'Контакты')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contacts.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/contacts-map.js') }}"></script>
@endpush


@section('content')
<section class="contacts-page">
    <div class="contacts-wrapper">
        <div class="contacts-card">
            <div class="contacts-header">
                <h1 class="contacts-title">Контакты</h1>
                <p class="contacts-subtitle">
                    Массажный салон с современным CRM для записи и управления клиентами
                </p>
            </div>

            <div class="contact-list">
                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="bi bi-telephone contact-icon"></i>
                    </div>
                    <div class="contact-content">
                        <span class="contact-label">Телефон</span>
                        <div class="contact-value">
                            <a href="tel:+79991234567" class="contact-link">
                                +7 (999) 123-45-67
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="bi bi-envelope contact-icon"></i>
                    </div>
                    <div class="contact-content">
                        <span class="contact-label">Email</span>
                        <div class="contact-value">
                            <a href="mailto:info@massage-crm.ru" class="contact-link">
                                info@massage-crm.ru
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="bi bi-geo-alt contact-icon"></i>
                    </div>
                    <div class="contact-content">
                        <span class="contact-label">Адрес</span>
                        <div class="contact-value">
                            г. Москва, ул. Примерная, д. 10<br>
                            <small style="color: var(--text-secondary); font-size: 0.9rem;">
                                (метро "Центральная", 5 минут пешком)
                            </small>
                        </div>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="bi bi-clock contact-icon"></i>
                    </div>
                    <div class="contact-content">
                        <span class="contact-label">Часы работы</span>
                        <div class="contact-value">
                            Ежедневно · 10:00 – 22:00
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="map-section">
            <div id="map"></div>
            <div class="map-controls">
                <button class="map-btn" id="zoomInBtn" title="Приблизить">
                    <i class="bi bi-plus-lg"></i>
                </button>
                <button class="map-btn" id="zoomOutBtn" title="Отдалить">
                    <i class="bi bi-dash-lg"></i>
                </button>
                <button class="map-btn" id="locateBtn" title="Моё местоположение">
                    <i class="bi bi-crosshair"></i>
                </button>
                <button class="map-btn" id="resetViewBtn" title="Сбросить вид">
                    <i class="bi bi-house-door"></i>
                </button>
            </div>
        </div>
    </div>
</section>
@endsection