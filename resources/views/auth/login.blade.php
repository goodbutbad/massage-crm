@extends('auth.layout')


    @section('content')
    <main class="main-content">
        <div class="auth-card">
            <h1 class="auth-title">Вход в аккаунт</h1>
            <p class="auth-subtitle">Введите свои данные для входа в систему</p>
            
            <!-- Форма входа -->
            <form action="{{ route('postLogin') }}" method="POST" id="loginForm">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email адрес</label>
                    <div class="input-group">
                        <input type="email" 
                               class="form-control form-control-custom @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email"
                               placeholder="example@email.com"
                               required>
                             
                    </div>
                </div>
                
                <!-- Пароль -->
                <div class="mb-4">
                    <label for="password" class="form-label">Пароль</label>
                    <div class="input-group position-relative">
                        <input type="password" 
                               class="form-control form-control-custom " 
                               id="password" 
                               name="password"
                               placeholder="Введите пароль"
                               required>

                    </div>
                </div>
                
                <!-- Кнопка входа -->
                <button type="submit" class="btn btn-custom-green mb-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Войти
                </button>
                
                <!-- Ссылка на регистрацию -->
                <div class="auth-footer">
                    <p class="mb-0">Ещё нет аккаунта? 
                        <a href="{{ route('register') }}" class="auth-link">Зарегистрироваться</a>
                    </p>
                </div>
            </form>
        </div>
    </main>
        
    <style>
        :root {
        --primary-green: #15c97e;
        --primary-green-hover: #0cb16c;
        --light-green: #d8f3dc;
        --background: #f8f9fa;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header стили (те же что и раньше) */
        .custom-header {
            background-color: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
        }
        
        .logo-text {
            font-size: 1.8rem;
            font-weight: 300;
            letter-spacing: 1px;
            color: var(--primary-green);
            text-decoration: none;
        }
        
        .logo-text span {
            font-weight: 500;
            color: #2d6a4f;
        }
        
        .btn-custom-green {
            background-color: var(--primary-green) !important;
            border-color: var(--primary-green) !important;
            color: white !important;
            padding: 12px 30px !important;
            border-radius: 8px !important;
            font-weight: 500 !important;
            transition: all 0.3s ease !important;
            width: 100%;
        }
        
        .btn-custom-green:hover {
            background-color: var(--primary-green-hover) !important;
            border-color: var(--primary-green-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 67, 50, 0.2);
        }
        
        /* Основной контент */
        .main-content {
            flex: 1;
            margin-top: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background-color: var(--background);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border: 1px solid #e9ecef;
        }
        
        .auth-title {
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
            font-size: 2rem;
        }
        
        .auth-subtitle {
            color: #6c757d;
            text-align: center;
            margin-bottom: 30px;
            font-size: 1rem;
        }
        
        .form-label {
            color: #495057;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-control-custom {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control-custom:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.1);
        }
        
        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }
        
        .form-check-label {
            color: #495057;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        
        .divider-text {
            padding: 0 15px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .social-login {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .social-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
            color: #495057;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            background-color: #f8f9fa;
            border-color: #adb5bd;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .auth-link {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .auth-link:hover {
            color: var(--primary-green-hover);
            text-decoration: underline;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }
        
        .password-toggle:hover {
            color: var(--primary-green);
        }
        
        @media (max-width: 768px) {
            .auth-card {
                padding: 30px 20px;
                margin: 20px;
            }
            
            .social-login {
                flex-direction: column;
            }
        }
    </style>
    @endsection


