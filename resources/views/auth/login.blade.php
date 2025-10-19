@extends('layouts.app')

@section('title', 'Вход в систему - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card login">
        <div class="auth-header">
            <div class="auth-header-content">
                <div class="auth-logo">
                    <span class="material-icons">domain</span>
                </div>
                <h1 class="auth-title">Вход в систему</h1>
                <p class="auth-subtitle">Добро пожаловать в ТЕХНОПОЛИС</p>
            </div>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">Email адрес</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input @error('email') error @endif" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        placeholder="Введите ваш email"
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input @error('password') error @endif" 
                        required
                        placeholder="Введите ваш пароль"
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="remember-group">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember" 
                        class="remember-checkbox"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label for="remember" class="remember-label">Запомнить меня</label>
                </div>

                <button type="submit" class="auth-btn">
                    <span class="material-icons">login</span>
                    Войти в систему
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <p style="color: var(--textGray); margin: 0;">
                Нет аккаунта? 
                <a href="{{ route('register') }}" class="auth-link">Зарегистрироваться</a>
            </p>
        </div>

        <!-- Тестовые аккаунты -->
        <div class="test-accounts">
            <h4 class="test-accounts-title">
                <span class="material-icons">info</span>
                Тестовые аккаунты
            </h4>
            <div class="test-account">
                <div class="test-account-role">Администратор</div>
                <div class="test-account-credentials">admin@technopolis.ru / password</div>
            </div>
            <div class="test-account">
                <div class="test-account-role">HR Микрон</div>
                <div class="test-account-credentials">hr@mikron.ru / password</div>
            </div>
            <div class="test-account">
                <div class="test-account-role">Представитель МИЭТ</div>
                <div class="test-account-credentials">career@miet.ru / password</div>
            </div>
            <div class="test-account">
                <div class="test-account-role">Соискатель</div>
                <div class="test-account-credentials">applicant@example.com / password</div>
            </div>
        </div>
    </div>
</div>
@endsection