@extends('auth.layout')


@section('content')
<main class="main-content">
    <div class="auth-card">
        <h1 class="auth-title">Создать аккаунт</h1>
        <p class="auth-subtitle">Заполните форму для регистрации</p>

        <form action="{{ route('postRegister') }}" method="POST" id="registerForm">
            @csrf
            <!-- Имя и Фамилия -->
            <div class="row mb-3">
                <div class="col-6">
                    <label for="firstName" class="form-label">Имя</label>
                    <input type="text"
                           class="form-control form-control-custom w-100"
                           id="firstName"
                           name="first_name"
                           placeholder="Ваше имя"
                           required>
                </div>

                <div class="col-6">
                    <label for="lastName" class="form-label">Фамилия</label>
                    <input type="text"
                           class="form-control form-control-custom w-100"
                           id="lastName"
                           name="last_name"
                           placeholder="Ваша фамилия"
                           required>
                </div>
            </div>

            <!-- Телефон -->
            <div class="mb-3">
                <label for="phone" class="form-label">Номер телефона</label>
                <input type="tel"
                       class="form-control form-control-custom"
                       id="phone"
                       name="phone_number"
                       placeholder="+7 (999) 123-45-67"
                       required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email адрес</label>
                <input type="email"
                       class="form-control form-control-custom"
                       id="email"
                       name="email"
                       placeholder="example@email.com"
                       required>
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Имя пользователя</label>
                <input type="text"
                       class="form-control form-control-custom"
                       id="username"
                       name="username"
                       placeholder="ivan123"
                       required>
            </div>

            <!-- Пароль -->
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password"
                       class="form-control form-control-custom"
                       id="password"
                       name="password"
                       placeholder="Создайте пароль"
                       required>
            </div>

            <button type="submit" class="btn btn-custom-green mb-3">
                <i class="bi bi-person-plus me-2"></i>Зарегистрироваться
            </button>

            <div class="auth-footer">
                <p class="mb-0">
                    Уже есть аккаунт?
                    <a href="{{ route('login') }}" class="auth-link">Войти</a>
                </p>
            </div>

        </form>
    </div>
</main>
@endsection

  <style>
        :root {
        --primary-green: #15c97e;
        --primary-green-hover: #0cb16c;
        --light-green: #d8f3dc;
        --background: #f8f9fa;
        }

        

        .main-content {
            background-color: var(--background);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        /* Карточка формы */
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 28px 40px;        /* меньше высота */
            width: 100%;
            max-width: 640px;          /* шире */
            border: 1px solid #e9ecef;
        }

        .auth-title {
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 6px;
            text-align: center;
            font-size: 1.9rem;
        }

        .auth-subtitle {
            color: #6c757d;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1rem;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-control-custom {
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 1rem;
        }

        .form-control-custom:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.1);
        }

        .btn-custom-green {
            background-color: var(--primary-green) !important;
            border-color: var(--primary-green) !important;
            color: white !important;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
        }

        .btn-custom-green:hover {
            background-color: var(--primary-green-hover);
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e9ecef;
        }

        .auth-link {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        /* Уменьшаем вертикальные отступы между полями */
        .mb-3 {
            margin-bottom: 16px !important;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 24px 20px;
            }
        }
    </style>