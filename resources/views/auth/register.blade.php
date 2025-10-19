@extends('layouts.app')

@section('title', 'Регистрация - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-header-content">
                <div class="auth-logo">
                    <span class="material-icons">person_add</span>
                </div>
                <h1 class="auth-title">Регистрация</h1>
                <p class="auth-subtitle">Присоединяйтесь к ТЕХНОПОЛИС</p>
            </div>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label">Имя пользователя</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input @error('name') error @endif" 
                            value="{{ old('name') }}" 
                            required 
                            autofocus
                            placeholder="Введите ваше имя"
                        >
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="full_name" class="form-label">Полное имя</label>
                        <input 
                            type="text" 
                            id="full_name" 
                            name="full_name" 
                            class="form-input @error('full_name') error @endif" 
                            value="{{ old('full_name') }}" 
                            required
                            placeholder="Введите ваше полное имя"
                        >
                        @error('full_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">Email адрес</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input @error('email') error @endif" 
                            value="{{ old('email') }}" 
                            required
                            placeholder="Введите ваш email"
                        >
                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Телефон</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input @error('phone') error @endif" 
                            value="{{ old('phone') }}"
                            placeholder="Введите ваш телефон"
                        >
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="role-group">
                    <h4 class="role-group-title">
                        <span class="material-icons">person</span>
                        Выберите роль
                    </h4>
                    <div class="role-options">
                        <div class="role-option">
                            <input type="radio" id="role_hr" name="role" value="hr" {{ old('role') == 'hr' ? 'checked' : '' }}>
                            <label for="role_hr">
                                <span class="material-icons" style="display: block; margin-bottom: 5px;">business</span>
                                HR (Компания)
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_university" name="role" value="university" {{ old('role') == 'university' ? 'checked' : '' }}>
                            <label for="role_university">
                                <span class="material-icons" style="display: block; margin-bottom: 5px;">school</span>
                                Представитель ВУЗа
                            </label>
                        </div>
                    </div>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="company-group" class="company-group {{ old('role') == 'hr' ? 'show' : '' }}">
                    <h4 class="company-group-title">
                        <span class="material-icons">business</span>
                        Информация о компании
                    </h4>
                    
                    <div class="form-group">
                        <label for="company_name" class="form-label">Название компании</label>
                        <input 
                            type="text" 
                            id="company_name" 
                            name="company_name" 
                            class="form-input @error('company_name') error @endif" 
                            value="{{ old('company_name') }}"
                            placeholder="Введите название вашей компании"
                        >
                        @error('company_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="company_inn" class="form-label">ИНН компании</label>
                        <input 
                            type="text" 
                            id="company_inn" 
                            name="company_inn" 
                            class="form-input @error('company_inn') error @endif" 
                            value="{{ old('company_inn') }}"
                            placeholder="Введите ИНН компании"
                        >
                        @error('company_inn')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="company_description" class="form-label">Описание компании</label>
                        <textarea 
                            id="company_description" 
                            name="company_description" 
                            class="form-textarea @error('company_description') error @endif" 
                            rows="3"
                            placeholder="Кратко опишите деятельность вашей компании"
                        >{{ old('company_description') }}</textarea>
                        @error('company_description')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Пароль</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input @error('password') error @endif" 
                            required
                            placeholder="Введите пароль (минимум 8 символов)"
                        >
                        @error('password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            required
                            placeholder="Повторите пароль"
                        >
                    </div>
                </div>

                <button type="submit" class="auth-btn">
                    <span class="material-icons">person_add</span>
                    Зарегистрироваться
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="material-icons info-icon">info</span>
                    <p class="info-text">
                        После регистрации ваша заявка будет отправлена на рассмотрение администратору. 
                        Вы получите уведомление о решении по email.
                    </p>
                </div>
            </div>
            
            <p style="color: var(--textGray); margin: 0;">
                Уже есть аккаунт? 
                <a href="{{ route('login') }}" class="auth-link">Войти</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('input[name="role"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const companyGroup = document.getElementById('company-group');
        const companyName = document.getElementById('company_name');
        const companyInn = document.getElementById('company_inn');
        const companyDescription = document.getElementById('company_description');
        
        if (this.value === 'hr') {
            companyGroup.classList.add('show');
            companyName.required = true;
            companyInn.required = true;
        } else {
            companyGroup.classList.remove('show');
            companyName.required = false;
            companyInn.required = false;
            companyName.value = '';
            companyInn.value = '';
            companyDescription.value = '';
        }
    });
});

// Показать группу компаний если роль уже выбрана
document.addEventListener('DOMContentLoaded', function() {
    const selectedRole = document.querySelector('input[name="role"]:checked');
    if (selectedRole && selectedRole.value === 'hr') {
        document.getElementById('company-group').classList.add('show');
        document.getElementById('company_name').required = true;
        document.getElementById('company_inn').required = true;
    }
});
</script>
@endpush
@endsection