@extends('layouts.main')

@section('title', 'Наши специалисты')

@section('content')
<div class="masters-public-container">
    <!-- Hero секция -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Наши специалисты</h1>
                <p class="hero-subtitle">
                    Профессионалы своего дела с многолетним опытом работы
                </p>
            </div>
        </div>
    </section>


    <!-- Сетка специалистов -->
    <section class="masters-grid-section">
        <div class="container">
            @if($masters->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h3>Специалисты пока не добавлены</h3>
                    <p>Скоро здесь появятся наши профессионалы</p>
                </div>
            @else
                <div class="masters-grid">
                    @foreach($masters as $master)
                        <div class="master-card">
                            <!-- Фото специалиста -->
                            <div class="master-image">
                                @if($master->avatar_url)
                                    <img src="{{ asset('storage/' . $master->avatar_url) }}" alt="{{ $master->first_name }} {{ $master->last_name }}">
                                @else
                                    <div class="master-initials">
                                        {{ $master->initials }}
                                    </div>
                                @endif
                                
                                @if($master->experience_years >= 10)
                                    <span class="master-badge">Опыт 10+ лет</span>
                                @endif
                            </div>

                            <!-- Информация -->
                            <div class="master-info">
                                <h3 class="master-name">
                                    {{ $master->first_name }} {{ $master->last_name }}
                                </h3>
                                
                                <p class="master-specialization">
                                    {{ $master->specialization ?? 'Массажист' }}
                                </p>

                                <div class="master-rating">
                                    @php
                                        $rating = $master->rating ?? 4.8;
                                        $fullStars = floor($rating);
                                        $halfStar = $rating - $fullStars >= 0.5;
                                    @endphp
                                    
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i == $fullStars + 1 && $halfStar)
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                    <span class="rating-value">{{ $rating }}</span>
                                </div>

                                <div class="master-stats">
                                    <div class="stat-item">
                                        <i class="bi bi-briefcase"></i>
                                        <span>Опыт: {{ $master->experience__years ?? 5 }} {{ trans_choice('год|года|лет', $master->experience__years ?? 5) }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="bi bi-calendar-check"></i>
                                        <span> 99+ процедур</span>
                                    </div>
                                </div>

                                <div class="master-about">
                                    {{ $master->about ?? 'Профессиональный массажист с индивидуальным подходом к каждому клиенту.' }}
                                </div>

                                <div class="master-footer">
                                    <a href="#" class="btn-details">
                                        Подробнее
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Пагинация -->
                @if($masters->hasPages())
                    <div class="pagination-wrapper">
                        {{ $masters->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <!-- CTA секция -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Запишитесь на процедуру прямо сейчас</h2>
                <p>Выберите удобное время и получите профессиональный уход</p>
                <a class="btn-cta">
                    Записаться онлайн
                    <i class="bi bi-calendar-check"></i>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
.masters-public-container {
    background: var(--surface-light);
}

/* Hero секция */
.hero-section {
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
    padding: 80px 0;
    margin-bottom: 40px;
    color: white;
    text-align: center;
}

.hero-content {
    max-width: 700px;
    margin: 0 auto;
}

.hero-title {
    font-size: 3rem;
    font-weight: 600;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

/* Фильтры */
.filters-section {
    margin-bottom: 40px;
}

.filters-wrapper {
    background: var(--surface-white);
    border: 1px solid var(--border-light);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.filter-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-tab {
    padding: 8px 20px;
    border: 1px solid var(--border-light);
    border-radius: 30px;
    background: var(--surface-white);
    color: var(--text-secondary);
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition-quick);
}

.filter-tab:hover {
    border-color: var(--primary-green);
    color: var(--primary-green);
}

.filter-tab.active {
    background: var(--primary-green);
    border-color: var(--primary-green);
    color: white;
}

.filter-search {
    position: relative;
    min-width: 300px;
}

.filter-search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
}

.filter-search input {
    width: 100%;
    padding: 10px 10px 10px 42px;
    border: 1px solid var(--border-light);
    border-radius: 30px;
    font-size: 0.95rem;
    transition: var(--transition-quick);
}

.filter-search input:focus {
    outline: none;
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

/* Сетка специалистов */
.masters-grid-section {
    padding: 20px 0 60px;
}

.masters-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* Карточка специалиста */
.master-card {
    background: var(--surface-white);
    border: 1px solid var(--border-light);
    border-radius: 24px;
    overflow: hidden;
    transition: var(--transition-base);
    position: relative;
}

.master-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border-color: var(--primary-green);
}

/* Фото */
.master-image {
    height: 280px;
    background: var(--surface-light);
    position: relative;
    overflow: hidden;
}

.master-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition-smooth);
}

.master-card:hover .master-image img {
    transform: scale(1.05);
}

.master-initials {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    font-weight: 600;
    color: var(--primary-green);
    background: var(--light-green);
}

.master-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: var(--primary-green);
    color: white;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
    z-index: 2;
}

/* Информация */
.master-info {
    padding: 24px;
}

.master-name {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.master-specialization {
    color: var(--primary-green);
    font-size: 0.95rem;
    font-weight: 500;
    margin-bottom: 12px;
}

/* Рейтинг */
.master-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 16px;
}

.master-rating i {
    color: #FBBF24;
    font-size: 1.1rem;
}

.master-rating .rating-value {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-left: 6px;
}

/* Статистика */
.master-stats {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.stat-item i {
    color: var(--primary-green);
}

/* О себе */
.master-about {
    color: var(--text-secondary);
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 20px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Футер карточки */
.master-footer {
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid var(--border-light);
}

.master-price {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-dark);
}

.btn-details {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--light-green);
    color: var(--primary-green);
    border-radius: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: var(--transition-quick);
}

.btn-details:hover {
    background: var(--primary-green);
    color: white;
    transform: translateX(4px);
}

.btn-details i {
    transition: var(--transition-quick);
}

.btn-details:hover i {
    transform: translateX(4px);
}

/* CTA секция */
.cta-section {
    background: var(--surface-white);
    padding: 80px 0;
    border-top: 1px solid var(--border-light);
}

.cta-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.cta-content h2 {
    font-size: 2.2rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 16px;
}

.cta-content p {
    color: var(--text-secondary);
    font-size: 1.1rem;
    margin-bottom: 30px;
}

.btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 40px;
    background: var(--primary-green);
    color: white;
    border-radius: 16px;
    font-weight: 500;
    font-size: 1.1rem;
    text-decoration: none;
    transition: var(--transition-base);
}

.btn-cta:hover {
    background: var(--dark-green);
    transform: translateY(-4px);
    box-shadow: 0 20px 30px rgba(16, 185, 129, 0.2);
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: var(--surface-white);
    border: 1px solid var(--border-light);
    border-radius: 24px;
}

.empty-state i {
    font-size: 5rem;
    color: var(--border-light);
    margin-bottom: 20px;
}

.empty-state h3 {
    font-size: 1.5rem;
    color: var(--text-dark);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--text-secondary);
    font-size: 1rem;
}

/* Пагинация */
.pagination-wrapper {
    margin-top: 40px;
}

/* Адаптивность */
@media (max-width: 1200px) {
    .masters-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .filters-wrapper {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-search {
        width: 100%;
    }
    
    .masters-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-content h2 {
        font-size: 1.8rem;
    }
    
    .master-footer {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .btn-details {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .filter-tabs {
        justify-content: center;
    }
    
    .master-image {
        height: 220px;
    }
    
    .master-name {
        font-size: 1.2rem;
    }
    
    .master-stats {
        flex-direction: column;
        gap: 8px;
    }
}
</style>
@endpush