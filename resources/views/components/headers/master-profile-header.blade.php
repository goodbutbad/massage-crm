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
                                    <li>
                                        <a href="{{ route('home') }}" class="dropdown-item dropdown-item-custom">
                                            <i class="bi bi-house"></i> На главную 
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('master.documentation') }}" class="dropdown-item dropdown-item-custom">
                                            <i class="bi bi-calendar-check"></i> Документация
                                        </a>
                                    </li>
                                
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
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
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>

