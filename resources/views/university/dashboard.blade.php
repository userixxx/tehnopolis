@extends('layouts.app')

@section('title', 'ВУЗ-панель - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/university.css') }}">
@endpush

@section('content')
<div class="university-header">
    <h1 class="university-title">ВУЗ-панель</h1>
    <div class="university-actions">
        <a href="{{ route('university.requests.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Подать заявку на стажировку
        </a>
        <a href="{{ route('university.requests') }}" class="btn btn-secondary">
            <span class="material-icons">school</span>
            Мои заявки
        </a>
    </div>
</div>

<!-- Статистика -->
<div class="university-stats-grid">
    <!-- Заявки на стажировки -->
    <div class="university-stat-card">
        <div class="university-stat-card-header">
            <div class="university-stat-card-icon">
                <span class="material-icons">school</span>
            </div>
            <h3 class="university-stat-card-title">Заявки на стажировки</h3>
        </div>
        <div class="university-stat-card-content">
            <div class="university-stat-item">
                <span class="university-stat-number">{{ $stats['internships']['total'] }}</span>
                <div class="university-stat-label">Всего</div>
            </div>
            <div class="university-stat-item">
                <span class="university-stat-number">{{ $stats['internships']['pending'] }}</span>
                <div class="university-stat-label">На рассмотрении</div>
            </div>
            <div class="university-stat-item">
                <span class="university-stat-number">{{ $stats['internships']['approved'] }}</span>
                <div class="university-stat-label">Одобрено</div>
            </div>
            <div class="university-stat-item">
                <span class="university-stat-number">{{ $stats['internships']['rejected'] }}</span>
                <div class="university-stat-label">Отклонено</div>
            </div>
        </div>
    </div>
</div>


<!-- Быстрые действия -->
<div class="university-quick-actions-card">
    <div class="university-quick-actions-header">
        <div class="university-quick-actions-icon">
            <span class="material-icons">flash_on</span>
        </div>
        <h3 class="university-quick-actions-title">Быстрые действия</h3>
    </div>
    <div class="university-quick-actions-grid">
        <a href="{{ route('university.requests.create') }}" class="university-quick-action-btn primary">
            <span class="material-icons">add</span>
            Подать заявку
        </a>
        <a href="{{ route('university.requests') }}" class="university-quick-action-btn secondary">
            <span class="material-icons">list</span>
            Мои заявки
        </a>
        <a href="{{ route('vacancies.public') }}" class="university-quick-action-btn">
            <span class="material-icons">work</span>
            Просмотр вакансий
        </a>
        <a href="{{ route('vacancies.public', ['employment_type' => 'internship']) }}" class="university-quick-action-btn">
            <span class="material-icons">school</span>
            Только стажировки
        </a>
    </div>
</div>

<!-- Информация для представителей ВУЗов -->
<div class="university-info-card">
    <div class="university-info-card-header">
        <div class="university-info-card-icon">
            <span class="material-icons">info</span>
        </div>
        <h3 class="university-info-card-title">Информация для представителей ВУЗов</h3>
    </div>
    <div class="university-info-content">
        <div class="university-info-section">
            <h4 class="university-info-section-title">Как подать заявку на стажировку:</h4>
            <ol class="university-info-list">
                <li>Выберите подходящую вакансию-стажировку</li>
                <li>Нажмите "Подать заявку на стажировку"</li>
                <li>Заполните данные студента</li>
                <li>Отправьте заявку на рассмотрение</li>
            </ol>
        </div>
        
        <div class="university-info-section">
            <h4 class="university-info-section-title">Статусы заявок:</h4>
            <ul class="university-info-list">
                <li>
                    <span class="university-status-badge warning"></span>
                    На рассмотрении
                </li>
                <li>
                    <span class="university-status-badge success"></span>
                    Одобрено
                </li>
                <li>
                    <span class="university-status-badge info"></span>
                    В процессе
                </li>
                <li>
                    <span class="university-status-badge success"></span>
                    Завершено
                </li>
                <li>
                    <span class="university-status-badge error"></span>
                    Отклонено
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection