
<header class="admin-header">
    <div class="header-left">
        <!-- Кнопка для мобильного меню (Alpine.js) -->
        <button class="sidebar-toggle" @click="sidebarOpen = !sidebarOpen">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="header-right">
        <!-- Уведомления -->
        {{-- <div class="dropdown notifications-dropdown">
            <button class="notification-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell"></i>
                <span class="notification-badge">3</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end notifications-menu">
                <div class="notifications-header">
                    <h6>Уведомления</h6>
                    <span class="badge">3 новых</span>
                </div>
                <div class="notifications-list">
                    <a href="#" class="notification-item unread">
                        <div class="notification-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">Новый пользователь зарегистрировался</p>
                            <span class="notification-time">5 минут назад</span>
                        </div>
                    </a>
                    <a href="#" class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">Новая запись на массаж</p>
                            <span class="notification-time">1 час назад</span>
                        </div>
                    </a>
                    <a href="#" class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-chat"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">Новый отзыв от клиента</p>
                            <span class="notification-time">3 часа назад</span>
                        </div>
                    </a>
                </div>
                <div class="notifications-footer">
                    <a href="#">Все уведомления</a>
                </div>
            </div>
        </div> --}}

        <!-- Профиль пользователя -->
        <div class="dropdown profile-dropdown">
            <button class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-avatar">
                    {{ $user?->initials ?? 'A' }}
                </div>
                <div class="profile-info">
                    <span class="profile-name">{{ $user?->first_name ?? 'Admin' }} {{ $user?->last_name ?? '' }}</span>
                    <span class="profile-role">{{ $user?->role ?? 'Администратор' }}</span>
                </div>
                <i class="bi bi-chevron-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end profile-menu">
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('postLogout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i>
                            Выйти
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
