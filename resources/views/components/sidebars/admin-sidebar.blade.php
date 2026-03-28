@props(['activeMenu' => 'dashboard'])

<aside class="admin-sidebar" id="adminSidebar">
    <!-- Логотип -->
    <div class="sidebar-logo">
        <a href="">
              <i class="bi bi-heart-pulse"></i>
            
            <span class="logo-text ">
                Массаж <span>CRM</span>
            </span>
        </a>
    </div>

    <!-- Меню -->
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" 
                   class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Дашборд</span>
                </a>
            </li>

            <li class="nav-group">
                <div class="nav-group-label">Управление</div>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Пользователи</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.appointments.index') }}"
                           class="nav-link {{ Route::is('admin.appointments.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Записи</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.services.index') }}"
                           class="nav-link {{ Route::is('admin.services.*') ? 'active' : '' }}">
                            <i class="bi bi-grid-3x3-gap-fill"></i>
                            <span>Услуги</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.service-difficulties.index') }}"
                           class="nav-link {{ Route::is('admin.service-difficulties.*') ? 'active' : '' }}">
                            <i class="bi bi-thermometer"></i>
                            <span>Уров. массажа</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}"
                           class="nav-link {{ Route::is('admin.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill"></i>
                            <span>Категории</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.masters.index') }}"
                           class="nav-link {{ Route::is('admin.masters.*') ? 'active' : '' }}">
                            <i class="bi bi-person-workspace"></i>
                            <span>Мастера</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-group">
                <div class="nav-group-label">Контент</div>
                <ul class="nav-group-items">
                    {{-- <li class="nav-item">
                        <a 
                           class="nav-link {{ $activeMenu === 'reviews' ? 'active' : '' }}">
                            <i class="bi bi-star"></i>
                            <span>Отзывы</span>
                        </a>
                    </li> --}}
                     <li class="nav-item">
                        <a href="{{ route('admin.incomes.index') }}"
                           class="nav-link {{ Route::is('admin.incomes.*') ? 'active' : '' }}" >
                            <i class="bi bi-cash-coin"></i>
                            <span>Доходы</span>
                        </a>
                    </li>
                  
                </ul>
            </li>

            <li class="nav-group">
                <div class="nav-group-label">Настройки</div>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a  
                           class="nav-link {{ $activeMenu === 'backup' ? 'active' : '' }}">
                            <i class="bi bi-database"></i>
                            <span>Бэкапы</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Футер сайдбара -->
    <div class="sidebar-footer">
        <div class="version-info">
            v1.0.0
        </div>
    </div>
</aside>


