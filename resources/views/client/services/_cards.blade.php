

@forelse ($services as $service)
   

    <div class="service-card"
         data-name="{{ mb_strtolower($service->name) }}"
         data-category="{{ $service->category?->slug ?? '' }}"
         data-duration="{{ $service->duration }}"
         data-difficulty="{{ $service->difficulty?->slug ?? '' }}">

        <div class="card-header">
            <div class="service-icon">
                <i class="{{ $service->icon ?? 'bi bi-gem' }}"></i>
            </div>
            <h3 class="service-title">{{ $service->name }}</h3>
            <p class="service-description">{{ $service->description }}</p>

            <div class="service-meta">
                <span class="duration-badge">
                    <i class="bi bi-clock"></i> {{ $service->duration }} мин
                </span>
                @if ($service->difficulty)
                    <span class="difficulty-badge {{ $service->difficulty->css_class ?? '' }}" title="{{ $service->difficulty->label }}">
                        <i class="{{ $service->difficulty->icon }}"></i>
                        {{ $service->difficulty->label }}
                    </span>
                @endif
            </div>
        </div>

        <div class="card-footer">
            <div class="price-container">
                <div class="service-price">
                    @if ($service->original_price && $service->original_price > $service->price)
                        <span class="original">{{ number_format($service->original_price, 0, '.', ' ') }} ₽</span>
                    @endif
                    {{ number_format($service->price, 0, '.', ' ') }} ₽
                </div>
                @auth
               @if (Auth::user()->role === 'user')
                <a href="{{ route('services.show', $service->id) }}" class="book-btn" data-service="{{ $service->name }}" data-id="{{ $service->id }}">
                    Записаться
                    <i class="bi bi-arrow-right"></i>
                </a>
                @endif
                @endauth
                @guest
                <a href="{{ route('login') }}" class="book-btn">
                    Войти, чтобы записаться
                    <i class="bi bi-arrow-right"></i>
                </a>
                @endguest
            </div>
        </div>
    </div>
@empty
    {{-- Пустой partial — JS покажет no-results блок --}}
@endforelse