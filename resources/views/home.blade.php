@extends('layouts.app')

@section('title', 'ТЕХНОПОЛИС - HR Платформа')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">ТЕХНОПОЛИС</h1>
        <p class="hero-subtitle">HR Платформа для управления персоналом</p>
        <div class="hero-cta">
            <a href="{{ route('vacancies.public') }}" class="btn btn-primary" style="background: white; color: var(--red); border: 2px solid white;">
                <span class="material-icons">work</span>
                Найти работу
            </a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline" style="color: white; border-color: white;">
                    <span class="material-icons">person_add</span>
                    Присоединиться
                </a>
            @endguest
        </div>
    </div>
</div>

<!-- Statistics Section -->
@if(isset($stats))
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-number">{{ $stats['companies'] ?? 0 }}</span>
        <div class="stat-label">Компаний</div>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['vacancies'] ?? 0 }}</span>
        <div class="stat-label">Вакансий</div>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['applications'] ?? 0 }}</span>
        <div class="stat-label">Откликов</div>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['internships'] ?? 0 }}</span>
        <div class="stat-label">Стажировок</div>
    </div>
</div>
@endif

<!-- Quick Actions for Authenticated Users -->
@auth
<div class="quick-actions">
    <h3 class="quick-actions-title">
        <span class="material-icons">dashboard</span>
        Быстрые действия
    </h3>
    <div class="actions-grid">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="action-btn primary">
                <span class="material-icons">admin_panel_settings</span>
                Админ-панель
            </a>
            <a href="{{ route('admin.pending-users') }}" class="action-btn">
                <span class="material-icons">person_add</span>
                Одобрение пользователей
            </a>
            <a href="{{ route('admin.companies') }}" class="action-btn">
                <span class="material-icons">business</span>
                Управление компаниями
            </a>
        @elseif(auth()->user()->isHr())
            <a href="{{ route('hr.dashboard') }}" class="action-btn primary">
                <span class="material-icons">business</span>
                HR-панель
            </a>
            <a href="{{ route('hr.vacancies') }}" class="action-btn">
                <span class="material-icons">work</span>
                Мои вакансии
            </a>
            <a href="{{ route('hr.resume-bank') }}" class="action-btn">
                <span class="material-icons">folder_open</span>
                Банк резюме
            </a>
            <a href="{{ route('hr.applications') }}" class="action-btn">
                <span class="material-icons">assignment</span>
                Заявки соискателей
            </a>
        @elseif(auth()->user()->isUniversity())
            <a href="{{ route('university.dashboard') }}" class="action-btn primary">
                <span class="material-icons">school</span>
                ВУЗ-панель
            </a>
            <a href="{{ route('university.internships') }}" class="action-btn">
                <span class="material-icons">assignment</span>
                Мои заявки
            </a>
        @endif
        <a href="{{ route('vacancies.public') }}" class="action-btn">
            <span class="material-icons">search</span>
            Все вакансии
        </a>
        <a href="{{ route('messages.index') }}" class="action-btn">
            <span class="material-icons">mail</span>
            Сообщения
        </a>
    </div>
</div>
@endauth

<!-- Features Section -->
<div class="features-section">
    <h2 class="text-center" style="font-size: 2.5rem; font-weight: 700; color: var(--textColor); margin-bottom: 20px;">
        Возможности платформы
    </h2>
    <p class="text-center" style="font-size: 1.2rem; color: var(--textGray); margin-bottom: 40px;">
        Современные инструменты для эффективного управления персоналом
    </p>
    
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">work</span>
            </div>
            <h3 class="feature-title">Управление вакансиями</h3>
            <p class="feature-description">
                Создавайте и публикуйте вакансии, управляйте откликами и находите подходящих кандидатов
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">people</span>
            </div>
            <h3 class="feature-title">Банк резюме</h3>
            <p class="feature-description">
                Централизованное хранение и поиск резюме соискателей с удобными фильтрами
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">analytics</span>
            </div>
            <h3 class="feature-title">Аналитика</h3>
            <p class="feature-description">
                Подробная статистика по вакансиям, откликам и эффективности рекрутинга
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">school</span>
            </div>
            <h3 class="feature-title">Стажировки</h3>
            <p class="feature-description">
                Организация стажировок для студентов и выпускников ВУЗов
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">chat</span>
            </div>
            <h3 class="feature-title">Коммуникации</h3>
            <p class="feature-description">
                Встроенная система сообщений для связи между HR, соискателями и ВУЗами
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <span class="material-icons">security</span>
            </div>
            <h3 class="feature-title">Безопасность</h3>
            <p class="feature-description">
                Надежная защита данных и контроль доступа для всех участников платформы
            </p>
        </div>
    </div>
</div>

<!-- Welcome Section for Guests -->
@guest
<div class="welcome-section">
    <h2 class="welcome-title">Присоединяйтесь к ТЕХНОПОЛИС</h2>
    <p class="welcome-text">
        Станьте частью инновационной экосистемы высоких технологий. 
        Найдите работу мечты или талантливых специалистов для вашей компании.
    </p>
    <div class="hero-cta">
        <a href="{{ route('register') }}" class="btn btn-primary">
            <span class="material-icons">person_add</span>
            Зарегистрироваться
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline">
            <span class="material-icons">login</span>
            Войти
        </a>
    </div>
</div>
@endguest

@endsection