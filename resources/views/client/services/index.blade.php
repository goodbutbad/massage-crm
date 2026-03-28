@extends('layouts.main')

@section('title', 'Услуги')

@push('styles')
<style>
    /* ── VARIABLES ─────────────────────────────────────────── */
  

    /* ── HERO ──────────────────────────────────────────────── */
    .services-hero {
        padding: 100px 0 60px;
        background: linear-gradient(135deg,
            rgba(240,253,244,0.3) 0%,
            rgba(255,255,255,0.9) 100%);
        position: relative;
        overflow: hidden;
    }
    .services-hero::before {
        content: '';
        position: absolute;
        top: -100px; right: -100px;
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(16,185,129,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-content { position: relative; z-index: 2; max-width: 700px; }

    .hero-title {
        font-size: 3.5rem; font-weight: 800; line-height: 1.3; margin-bottom: 20px;
        background: linear-gradient(135deg, #064E3B 0%, var(--primary-green) 100%);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    .hero-description {
        font-size: 1.25rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 30px;
    }
    .hero-stats { display: flex; gap: 30px; flex-wrap: wrap; margin-top: 40px; }
    .stat-item  { display: flex; flex-direction: column; }
    .stat-number { font-size: 2rem; font-weight: 700; color: var(--primary-green); line-height: 1; }
    .stat-label  { font-size: 0.875rem; color: var(--text-secondary); margin-top: 4px; }

    /* ── FILTERS ───────────────────────────────────────────── */
    .filters-section {
        padding: 20px 0;
        background: rgba(255,255,255,0.95);
        position: sticky; top: 70px; z-index: 100;
        border-bottom: 1px solid var(--border-light);
        backdrop-filter: blur(10px);
    }
    .filters-container { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

    /* Search */
    .search-wrapper { flex: 1; min-width: 250px; position: relative; }
    .search-input {
        width: 100%; padding: 13px 44px 13px 44px;
        border: 1px solid var(--border-light); border-radius: 12px;
        font-size: 1rem; background: var(--surface-white);
        transition: var(--transition-smooth); box-shadow: var(--shadow-subtle);
    }
    .search-input:focus {
        outline: none; border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
    }
    .search-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); pointer-events: none; }

    /* Spinner inside search */
    .search-spinner {
        position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
        width: 16px; height: 16px;
        border: 2px solid var(--border-light);
        border-top-color: var(--primary-green);
        border-radius: 50%;
        animation: spin .6s linear infinite;
        display: none;
    }
    .search-spinner.visible { display: block; }
    @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }

    /* Category buttons */
    .category-filters { display: flex; gap: 8px; flex-wrap: wrap; }
    .category-btn {
        padding: 9px 18px;
        background: var(--surface-light); border: 1px solid var(--border-light);
        border-radius: 50px; color: var(--text-secondary);
        font-size: 0.875rem; font-weight: 500; cursor: pointer;
        transition: var(--transition-smooth); white-space: nowrap;
        position: relative;
    }
    .category-btn:hover { background: var(--surface-white); border-color: var(--primary-green); color: var(--primary-green); transform: translateY(-1px); }
    .category-btn.active {
        background: var(--primary-green); border-color: var(--primary-green);
        color: white; box-shadow: 0 4px 12px rgba(16,185,129,0.25);
    }
    .category-btn.loading::after {
        content: '';
        position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
        width: 8px; height: 8px;
        border: 1.5px solid rgba(255,255,255,0.5); border-top-color: #fff;
        border-radius: 50%; animation: spin .5s linear infinite;
    }

    .filter-reset {
        padding: 9px 18px; background: transparent; border: 1px solid var(--border-light);
        border-radius: 50px; color: var(--text-secondary); font-size: 0.875rem;
        cursor: pointer; transition: var(--transition-smooth); white-space: nowrap;
    }
    .filter-reset:hover { border-color: var(--text-secondary); color: var(--text-primary); }

    /* Results counter */
    .results-count {
        font-size: .82rem; color: var(--text-secondary);
        white-space: nowrap; margin-left: auto;
        transition: opacity .2s;
    }
    .results-count.updating { opacity: .4; }

    /* ── SERVICES GRID ─────────────────────────────────────── */
    .services-section {
        padding: 50px 0 100px;
        background: linear-gradient(180deg, var(--surface-white) 0%, var(--surface-light) 100%);
    }

    /* Grid container with min-height to prevent layout jumps */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        min-height: 300px;
        position: relative;
    }

    /* Cards */
    .service-card {
        background: var(--surface-white); border-radius: 20px; overflow: hidden;
        border: 1px solid var(--border-light); transition: var(--transition-smooth);
        position: relative;
        animation: fadeUp 0.5s ease both;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .service-card:hover { transform: translateY(-8px); border-color: var(--primary-green); box-shadow: var(--shadow-large); }
    .service-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
        background: linear-gradient(90deg, var(--primary-green), var(--light-green));
        transform: scaleX(0); transform-origin: left; transition: transform 0.4s ease;
    }
    .service-card:hover::before { transform: scaleX(1); }

    /* Stagger animation delay for initial cards */
    .service-card:nth-child(1) { animation-delay: .05s; }
    .service-card:nth-child(2) { animation-delay: .10s; }
    .service-card:nth-child(3) { animation-delay: .15s; }
    .service-card:nth-child(4) { animation-delay: .20s; }
    .service-card:nth-child(5) { animation-delay: .25s; }
    .service-card:nth-child(6) { animation-delay: .30s; }

    .card-header { padding: 28px 28px 18px; }
    .service-icon {
        width: 58px; height: 58px; background: var(--light-green); border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        color: var(--primary-green); font-size: 1.75rem; margin-bottom: 18px;
        transition: var(--transition-smooth);
    }
    .service-card:hover .service-icon {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
        color: white;
    }
    .service-title { font-size: 1.35rem; font-weight: 700; color: var(--text-primary); margin-bottom: 10px; line-height: 1.3; }
    .service-description { color: var(--text-secondary); line-height: 1.6; margin-bottom: 16px; min-height: 72px; }
    .service-meta { display: flex; align-items: center; gap: 10px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border-light); flex-wrap: wrap; }

    .duration-badge,
    .difficulty-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; background: var(--surface-light);
        border-radius: 50px; font-size: .75rem; font-weight: 500; color: var(--text-secondary);
    }
    .difficulty-badge.easy   { color: var(--primary-green); background: var(--light-green); }
    .difficulty-badge.medium { color: #D97706; background: #FEF3C7; }
    .difficulty-badge.hard   { color: #DC2626; background: #FEE2E2; }

    .card-footer { padding: 18px 28px 26px; background: var(--surface-light); border-top: 1px solid var(--border-light); }
    .price-container { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
    .service-price { font-size: 1.5rem; font-weight: 800; color: var(--primary-green); }
    .service-price .original { font-size: 1rem; color: var(--text-secondary); text-decoration: line-through; margin-right: 6px; }

    .book-btn {
        padding: 10px 22px; background: var(--primary-green); color: white;
        border: none; border-radius: 10px; font-weight: 600; cursor: pointer;
        transition: var(--transition-smooth); display: inline-flex; align-items: center; gap: 8px;
        white-space: nowrap;
    }
    .book-btn:hover { background: var(--dark-green); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.3); }
    .book-btn:hover i { transform: translateX(3px); }
    .book-btn i { transition: transform 0.3s ease; }

    /* ── NO RESULTS ────────────────────────────────────────── */
    .no-results {
        grid-column: 1 / -1; text-align: center; padding: 80px 20px; display: none;
        animation: fadeUp .4s ease both;
    }
    .no-results.visible { display: block; }
    .no-results-icon { font-size: 4rem; color: var(--border-light); margin-bottom: 20px; }
    .no-results-title { font-size: 1.5rem; color: var(--text-primary); margin-bottom: 10px; }
    .no-results-text { color: var(--text-secondary); max-width: 400px; margin: 0 auto 20px; }

    /* ── SKELETON LOADER ───────────────────────────────────── */
    .skeleton-card {
        background: var(--surface-white); border-radius: 20px;
        border: 1px solid var(--border-light); overflow: hidden;
        animation: fadeUp .3s ease both;
    }
    .skeleton-body { padding: 28px; }
    .skeleton-pulse {
        background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.4s infinite;
        border-radius: 8px;
    }
    @keyframes shimmer { to { background-position: -200% 0; } }
    .skeleton-icon  { width: 58px; height: 58px; border-radius: 16px; margin-bottom: 18px; }
    .skeleton-title { height: 22px; width: 70%; margin-bottom: 12px; }
    .skeleton-line  { height: 14px; width: 100%; margin-bottom: 8px; }
    .skeleton-line.short { width: 60%; }
    .skeleton-footer { padding: 18px 28px; background: var(--surface-light); border-top: 1px solid var(--border-light); display: flex; justify-content: space-between; align-items: center; }
    .skeleton-price { height: 28px; width: 100px; }
    .skeleton-btn   { height: 40px; width: 120px; border-radius: 10px; }

    /* ── CTA ───────────────────────────────────────────────── */
    .services-cta {
        padding: 80px 0; margin-top: 40px;
        background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
        text-align: center;
    }
    .cta-content { max-width: 600px; margin: 0 auto; }
    .cta-title { font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 20px; }
    .cta-text  { color: rgba(255,255,255,0.9); font-size: 1.125rem; margin-bottom: 30px; line-height: 1.6; }

    /* ── RESPONSIVE ────────────────────────────────────────── */
    @media (max-width: 992px) {
        .hero-title { font-size: 2.75rem; }
        .filters-container { flex-direction: column; align-items: stretch; }
        .search-wrapper { min-width: 100%; }
        .category-filters { justify-content: center; }
        .results-count { margin-left: 0; }
        .services-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    }
    @media (max-width: 768px) {
        .services-hero { padding: 80px 0 40px; text-align: center; }
        .hero-title { font-size: 2.25rem; }
        .hero-stats { justify-content: center; }
        .cta-title  { font-size: 2rem; }
    }
    @media (max-width: 576px) {
        .hero-title { font-size: 1.875rem; }
        .services-grid { grid-template-columns: 1fr; gap: 20px; }
        .card-header, .card-footer { padding: 20px; }
        .price-container { flex-direction: column; align-items: stretch; gap: 12px; }
        .book-btn { width: 100%; justify-content: center; }
        .cta-title { font-size: 1.75rem; }
    }
</style>
@endpush

@section('content')

<section class="services-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Профессиональные услуги массажа</h1>
            <p class="hero-description">
                От классического до специализированного массажа — выберите процедуру,
                которая идеально подходит для вашего состояния и целей.
            </p>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['services_count'] }}</span>
                    <span class="stat-label">Услуг</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">4.9</span>
                    <span class="stat-label">Средняя оценка</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     FILTERS
══════════════════════════════════════ --}}
<section class="filters-section" id="filtersSection">
    <div class="container">
        <div class="filters-container">

            {{-- Поиск --}}
            <div class="search-wrapper">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       id="serviceSearch"
                       class="search-input"
                       placeholder="Поиск услуг, например: расслабляющий массаж"
                       value="{{ request('search') }}"
                       autocomplete="off">
                <div class="search-spinner" id="searchSpinner"></div>
            </div>

            {{-- Категории --}}
            <div class="category-filters" id="categoryFilters">
                <button class="category-btn {{ !request('category') ? 'active' : '' }}"
                        data-category="">
                    Все услуги
                </button>
                @foreach ($categories as $cat)
                    <button class="category-btn {{ request('category') == $cat->id ? 'active' : '' }}"
                            data-category="{{ $cat->id }}">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            {{-- Сброс --}}
            <button class="filter-reset" id="resetFilters">
                <i class="bi bi-arrow-clockwise me-1"></i>Сбросить
            </button>

            {{-- Счётчик результатов --}}
            <span class="results-count" id="resultsCount">
                {{ count($services) }} {{ trans_choice('услуга|услуги|услуг', count($services)) }}
            </span>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     SERVICES GRID
══════════════════════════════════════ --}}
<section class="services-section">
    <div class="container">
        <div class="services-grid" id="servicesGrid">

            {{-- Начальные карточки (SSR) --}}
            @include('client.services._cards', ['services' => $services])

            {{-- Состояние "ничего не найдено" --}}
            <div class="no-results {{ count($services) === 0 ? 'visible' : '' }}" id="noResults">
                <div class="no-results-icon"><i class="bi bi-search"></i></div>
                <h3 class="no-results-title">Услуги не найдены</h3>
                <p class="no-results-text">Попробуйте изменить критерии поиска или выберите другую категорию.</p>
                <button class="filter-reset mt-4" id="resetFiltersFromEmpty">
                    <i class="bi bi-arrow-clockwise me-1"></i>Сбросить фильтры
                </button>
            </div>

        </div>
    </div>
</section>


<section class="services-cta">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Не нашли нужную услугу?</h2>
            <p class="cta-text">
                Наши специалисты подберут для вас индивидуальную программу массажа,
                учитывая ваши потребности и состояние здоровья.
            </p>
            <a href="/contacts" class="btn btn-custom-green btn-lg">
                <i class="bi bi-chat-dots me-2"></i>
                Получить консультацию
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Элементы ────────────────────────────────────────────
    const searchInput    = document.getElementById('serviceSearch');
    const spinner        = document.getElementById('searchSpinner');
    const categoryBtns   = document.querySelectorAll('.category-btn');
    const resetBtns      = document.querySelectorAll('#resetFilters, #resetFiltersFromEmpty');
    const grid           = document.getElementById('servicesGrid');
    const noResults      = document.getElementById('noResults');
    const resultsCount   = document.getElementById('resultsCount');

    // ── Состояние ───────────────────────────────────────────
    let state = {
        search:   '{{ addslashes(request("search", "")) }}',
        category: '{{ request("category", "") }}',
    };

    let abortController = null;   // для отмены висящего запроса
    let debounceTimer   = null;

    // ── Debounce helper ─────────────────────────────────────
    function debounce(fn, delay) {
        return (...args) => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fn(...args), delay);
        };
    }

    // ── Склонение числительных ───────────────────────────────
    function pluralize(n, forms) {
        // forms = ['услуга', 'услуги', 'услуг']
        const mod10 = n % 10, mod100 = n % 100;
        if (mod10 === 1 && mod100 !== 11)           return `${n} ${forms[0]}`;
        if ([2,3,4].includes(mod10) && ![12,13,14].includes(mod100)) return `${n} ${forms[1]}`;
        return `${n} ${forms[2]}`;
    }

    // ── Skeleton loaders ────────────────────────────────────
    function skeletonHTML(count = 3) {
        return Array.from({ length: count }, () => `
            <div class="skeleton-card">
                <div class="skeleton-body">
                    <div class="skeleton-pulse skeleton-icon"></div>
                    <div class="skeleton-pulse skeleton-title"></div>
                    <div class="skeleton-pulse skeleton-line"></div>
                    <div class="skeleton-pulse skeleton-line"></div>
                    <div class="skeleton-pulse skeleton-line short"></div>
                </div>
                <div class="skeleton-footer">
                    <div class="skeleton-pulse skeleton-price"></div>
                    <div class="skeleton-pulse skeleton-btn"></div>
                </div>
            </div>`).join('');
    }

    // ── Основной fetch-запрос ────────────────────────────────
    async function fetchServices() {
        // Отмена предыдущего запроса
        if (abortController) abortController.abort();
        abortController = new AbortController();

        spinner.classList.add('visible');
        resultsCount.classList.add('updating');
        noResults.classList.remove('visible');

        // Удаляем старые карточки и ставим скелетоны
        grid.querySelectorAll('.service-card, .skeleton-card').forEach(c => c.remove());
        noResults.insertAdjacentHTML('beforebegin', skeletonHTML(3));

        // Строим URL
        const params = new URLSearchParams();
        if (state.search)   params.set('search',   state.search);
        if (state.category) params.set('category', state.category);
        const qs  = params.toString();
        const url = `{{ url()->current() }}${qs ? '?' + qs : ''}`;

        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: abortController.signal,
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();

            // Убираем скелетоны
            grid.querySelectorAll('.skeleton-card').forEach(c => c.remove());

            // Вставляем новые карточки перед #noResults
            noResults.insertAdjacentHTML('beforebegin', data.html);

            // Счётчик и пустой стейт
            resultsCount.textContent = pluralize(data.count, ['услуга','услуги','услуг']);
            noResults.classList.toggle('visible', data.count === 0);

            // Синхронизируем URL
            window.history.replaceState(null, '', url);

        } catch (err) {
            if (err.name === 'AbortError') return;
            grid.querySelectorAll('.skeleton-card').forEach(c => c.remove());
            console.error('Services fetch error:', err);
        } finally {
            spinner.classList.remove('visible');
            resultsCount.classList.remove('updating');
        }
    }

    // ── Обработчик поиска (debounce 350ms) ──────────────────
    const debouncedFetch = debounce(fetchServices, 350);

    searchInput.addEventListener('input', (e) => {
        state.search = e.target.value.trim();
        debouncedFetch();
    });

    // Сброс поиска по Escape
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchInput.value = '';
            state.search = '';
            debouncedFetch();
        }
    });

    // ── Обработчик категорий (мгновенно) ────────────────────
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Убираем активный класс
            categoryBtns.forEach(b => { b.classList.remove('active'); });
            btn.classList.add('active');

            state.category = btn.dataset.category;

            // Отменяем pending debounce и делаем запрос сразу
            clearTimeout(debounceTimer);
            fetchServices();
        });
    });

    // ── Сброс фильтров ───────────────────────────────────────
    resetBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            searchInput.value = '';
            state.search   = '';
            state.category = '';

            categoryBtns.forEach(b => b.classList.remove('active'));
            categoryBtns[0].classList.add('active'); // «Все услуги»

            clearTimeout(debounceTimer);
            fetchServices();

            searchInput.focus();
        });
    });

});
</script>
@endpush