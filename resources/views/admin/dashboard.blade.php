@extends('layouts.app')

@section('title', 'Админ-панель - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="admin-header">
    <h1 class="admin-title">Админ-панель</h1>
    <div class="admin-actions">
        <a href="{{ route('admin.statistics') }}" class="btn btn-primary">
            <span class="material-icons">analytics</span>
            Статистика платформы
        </a>
        <a href="{{ route('admin.companies') }}" class="btn btn-primary">
            <span class="material-icons">business</span>
            Управление компаниями
        </a>
        <a href="{{ route('admin.vacancies') }}" class="btn btn-secondary">
            <span class="material-icons">work</span>
            Управление вакансиями
        </a>
    </div>
</div>

<!-- Статистика -->
<div class="stats-grid">
    <!-- Компании -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <span class="material-icons">business</span>
            </div>
            <h3 class="stat-card-title">Компании</h3>
        </div>
        <div class="stat-card-content">
            <div class="stat-item">
                <span class="stat-number">{{ $stats['companies']['total'] }}</span>
                <div class="stat-label">Всего</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['companies']['pending'] }}</span>
                <div class="stat-label">На модерации</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['companies']['approved'] }}</span>
                <div class="stat-label">Одобрено</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['companies']['suspended'] }}</span>
                <div class="stat-label">Заблокировано</div>
            </div>
        </div>
    </div>

    <!-- Вакансии -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <span class="material-icons">work</span>
            </div>
            <h3 class="stat-card-title">Вакансии</h3>
        </div>
        <div class="stat-card-content">
            <div class="stat-item">
                <span class="stat-number">{{ $stats['vacancies']['total'] }}</span>
                <div class="stat-label">Всего</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['vacancies']['pending'] }}</span>
                <div class="stat-label">На модерации</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['vacancies']['published'] }}</span>
                <div class="stat-label">Опубликовано</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['vacancies']['rejected'] }}</span>
                <div class="stat-label">Отклонено</div>
            </div>
        </div>
    </div>

    <!-- Заявки -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <span class="material-icons">description</span>
            </div>
            <h3 class="stat-card-title">Заявки соискателей</h3>
        </div>
        <div class="stat-card-content">
            <div class="stat-item">
                <span class="stat-number">{{ $stats['applications']['total'] }}</span>
                <div class="stat-label">Всего</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['applications']['new'] }}</span>
                <div class="stat-label">Новые</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['applications']['accepted'] }}</span>
                <div class="stat-label">Принято</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['applications']['rejected'] }}</span>
                <div class="stat-label">Отклонено</div>
            </div>
        </div>
    </div>

    <!-- Стажировки -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <span class="material-icons">school</span>
            </div>
            <h3 class="stat-card-title">Стажировки</h3>
        </div>
        <div class="stat-card-content">
            <div class="stat-item">
                <span class="stat-number">{{ $stats['internships']['total'] }}</span>
                <div class="stat-label">Всего</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['internships']['pending'] }}</span>
                <div class="stat-label">На рассмотрении</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['internships']['approved'] }}</span>
                <div class="stat-label">Одобрено</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $stats['internships']['rejected'] }}</span>
                <div class="stat-label">Отклонено</div>
            </div>
        </div>
    </div>
</div>

<!-- Быстрые действия -->
<div class="quick-actions-card">
    <div class="quick-actions-header">
        <div class="quick-actions-icon">
            <span class="material-icons">flash_on</span>
        </div>
        <h3 class="quick-actions-title">Быстрые действия</h3>
    </div>
    <div class="quick-actions-grid">
        <a href="{{ route('admin.statistics') }}" class="quick-action-btn quick-action-featured">
            <span class="material-icons">analytics</span>
            Статистика платформы
        </a>
        
        <a href="{{ route('admin.companies') }}" class="quick-action-btn">
            <span class="material-icons">business</span>
            Управление компаниями
        </a>
        
        <a href="{{ route('admin.vacancies') }}" class="quick-action-btn">
            <span class="material-icons">work</span>
            Модерация вакансий
        </a>
        
        <a href="{{ route('admin.pending-users') }}" class="quick-action-btn">
            <span class="material-icons">person_add</span>
            Одобрение пользователей
            @if(\App\Models\User::pending()->count() > 0)
                <span class="badge badge-error">{{ \App\Models\User::pending()->count() }}</span>
            @endif
        </a>
        
        <a href="{{ route('admin.activity-logs') }}" class="quick-action-btn">
            <span class="material-icons">history</span>
            Журнал действий
        </a>
        
        <a href="{{ route('admin.resume-bank-access-requests') }}" class="quick-action-btn">
            <span class="material-icons">folder_shared</span>
            Запросы доступа к банку резюме
            @if(\App\Models\Company::withResumeBankAccessRequest()->count() > 0)
                <span class="badge badge-warning">{{ \App\Models\Company::withResumeBankAccessRequest()->count() }}</span>
            @endif
        </a>
    </div>
</div>

<!-- Основной контент -->
<div class="content-grid">
    <!-- Последние компании -->
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title">
                <span class="material-icons">business</span>
                Последние компании
            </h3>
            <a href="{{ route('admin.companies') }}" class="content-card-action">
                Все компании
            </a>
        </div>
        
        @if($recentCompanies->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Платформа</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentCompanies as $company)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.companies.show', $company) }}">
                                        {{ $company->name }}
                                    </a>
                                </td>
                                <td>{{ $company->platform->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $company->status === 'approved' ? 'success' : ($company->status === 'pending' ? 'warning' : 'error') }}">
                                        {{ $company->status === 'approved' ? 'Одобрена' : ($company->status === 'pending' ? 'На модерации' : 'Отклонена') }}
                                    </span>
                                </td>
                                <td>{{ $company->created_at->format('d.m.Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-icons">business</span>
                </div>
                <p class="empty-state-text">Компании не найдены</p>
            </div>
        @endif
    </div>

    <!-- Последние вакансии -->
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title">
                <span class="material-icons">work</span>
                Последние вакансии
            </h3>
            <a href="{{ route('admin.vacancies') }}" class="content-card-action">
                Все вакансии
            </a>
        </div>
        
        @if($recentVacancies->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Компания</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentVacancies as $vacancy)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.vacancies.show', $vacancy) }}">
                                        {{ Str::limit($vacancy->title, 30) }}
                                    </a>
                                </td>
                                <td>{{ $vacancy->company->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $vacancy->status === 'published' ? 'success' : ($vacancy->status === 'pending' ? 'warning' : 'error') }}">
                                        {{ $vacancy->status === 'published' ? 'Опубликована' : ($vacancy->status === 'pending' ? 'На модерации' : 'Отклонена') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-icons">work</span>
                </div>
                <p class="empty-state-text">Вакансии не найдены</p>
            </div>
        @endif
    </div>
</div>

<!-- Последние действия -->
<div class="activity-card">
    <div class="activity-card-header">
        <h3 class="activity-card-title">
            <span class="material-icons">history</span>
            Последние действия
        </h3>
        <a href="{{ route('admin.activity-logs') }}" class="activity-card-action">
            Все действия
        </a>
    </div>
    
    @if($recentActivity->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Действие</th>
                        <th>Пользователь</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentActivity as $activity)
                        <tr>
                            <td>{{ $activity->description }}</td>
                            <td>{{ $activity->causer ? $activity->causer->name : 'Система' }}</td>
                            <td>{{ $activity->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-icons">history</span>
            </div>
            <p class="empty-state-text">Действия не найдены</p>
        </div>
    @endif
</div>
@endsection