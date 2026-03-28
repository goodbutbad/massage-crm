<header class="custom-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light p-0">
            <div class="container-fluid p-0">
                <a class="logo-text">
                    <i class="bi bi-heart-pulse"></i>
                    Массаж
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                                class="{{ Route::is('home') ? 'nav-link nav-link-custom active' : 'nav-link nav-link-custom' }}">
                                Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('services.index') }}" 
                            class="{{ Route::is('services.*') ? 'nav-link nav-link-custom active' : 'nav-link nav-link-custom' }}">
                                Услуги
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('masters.index') }}" 
                             class="{{ Route::is('masters.*') ? 'nav-link nav-link-custom active' : 'nav-link nav-link-custom' }}">
                                Специалисты
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('contacts') }}" 
                            class="{{ Route::is('contacts') ? 'nav-link nav-link-custom active' : 'nav-link nav-link-custom' }}">
                                Контакты
                            </a>
                        </li>
                    </ul>

                    <!-- Кнопки и профиль -->
                    <div class="d-flex align-items-center btn-container">
    @auth
        <div class="dropdown me-3">
            <button class="btn user-profile-btn dropdown-toggle" type="button" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i> {{ auth()->user()->full_name }} &nbsp;
            </button>
            <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="userDropdown">

                @switch(auth()->user()->role)

                    @case('master')
                        <li>
                            <a class="dropdown-item dropdown-item-custom" href="{{ route('master.profile.index') }}">
                                <i class="bi bi-person-workspace"></i> Кабинет мастера
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.profile.settings') }}" class="dropdown-item dropdown-item-custom">
                                <i class="bi bi-gear"></i> Настройки
                            </a>
                        </li>
                        
                    @break

                    @case('user')
                        <li>
                            <a class="dropdown-item dropdown-item-custom" href="{{ route('client.profile.index') }}">
                                <i class="bi bi-person"></i> Мой профиль
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-custom" href="{{ route('client.profile.index') }}">
                                <i class="bi bi-calendar-check"></i> Мои записи
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('client.profile.settings') }}" class="dropdown-item dropdown-item-custom">
                                <i class="bi bi-gear"></i> Настройки
                            </a>
                        </li>
                    @break
                    @case('admin')
                        <li>
                            <a class="dropdown-item dropdown-item-custom" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Админ панель
                            </a>
                        </li>
                    @break

                @endswitch

                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('postLogout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-item-custom">
                            <i class="bi bi-box-arrow-right"></i> Выйти
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        @if(auth()->user()->role === 'user')
            <a href="{{ route('services.index') }}" class="btn btn-custom-green">Записаться</a>
        @endif

    @endauth

    @guest
        <a href="{{ route('login') }}" class="btn btn-outline-custom me-2">Войти</a>
        <a href="{{ route('register') }}" class="btn btn-custom-green">Регистрация</a>
    @endguest
</div>
                </div>
            </div>
        </nav>
    </div>
</header>

