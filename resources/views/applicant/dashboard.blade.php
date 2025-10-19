@extends('layouts.app')

@section('title', 'Личный кабинет соискателя')

@section('content')
<div class="applicant-dashboard">
    <!-- Заголовок -->
    <div class="applicant-header">
        <div class="header-content">
            <h1 class="header-title">Личный кабинет</h1>
            <p class="header-subtitle">{{ Auth::user()->name }}</p>
        </div>
    </div>

    <!-- Статистика -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <span class="material-icons">description</span>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Всего откликов</div>
            </div>
        </div>
        
        <div class="stat-card stat-new">
            <div class="stat-icon">
                <span class="material-icons">fiber_new</span>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['new'] }}</div>
                <div class="stat-label">Новые</div>
            </div>
        </div>
        
        <div class="stat-card stat-reviewed">
            <div class="stat-icon">
                <span class="material-icons">visibility</span>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['reviewed'] }}</div>
                <div class="stat-label">На рассмотрении</div>
            </div>
        </div>
        
        <div class="stat-card stat-accepted">
            <div class="stat-icon">
                <span class="material-icons">check_circle</span>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['accepted'] }}</div>
                <div class="stat-label">Принятые</div>
            </div>
        </div>
        
        <div class="stat-card stat-rejected">
            <div class="stat-icon">
                <span class="material-icons">cancel</span>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['rejected'] }}</div>
                <div class="stat-label">Отклоненные</div>
            </div>
        </div>
    </div>

    <!-- Мои заявки -->
    <div class="applications-section">
        <div class="section-header">
            <h2 class="section-title">Мои заявки</h2>
            <a href="{{ route('applicant.applications') }}" class="btn btn-outline">
                Все заявки
                <span class="material-icons">arrow_forward</span>
            </a>
        </div>

        @if($applications->count() > 0)
            <div class="applications-list">
                @foreach($applications->take(5) as $application)
                    <div class="application-item">
                        <div class="application-info">
                            <h3 class="application-title">{{ $application->vacancy->title }}</h3>
                            <div class="application-meta">
                                <span class="meta-item">
                                    <span class="material-icons">business</span>
                                    {{ $application->vacancy->company->name }}
                                </span>
                                <span class="meta-item">
                                    <span class="material-icons">schedule</span>
                                    {{ $application->created_at->diffForHumans() }}
                                </span>
                                <span class="meta-item">
                                    <span class="material-icons">event</span>
                                    {{ $application->created_at->diffInDays(now()) }} дней назад
                                </span>
                            </div>
                        </div>
                        <div class="application-status">
                            <span class="badge {{ \App\Enums\ApplicationStatus::from($application->status)->badgeClass() }}">
                                {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <span class="material-icons">description</span>
                <p>У вас пока нет откликов</p>
                <a href="{{ route('vacancies') }}" class="btn btn-primary">
                    Найти вакансии
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.applicant-dashboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
}

/* Заголовок */
.applicant-header {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
    padding: 40px;
    border-radius: 16px;
    margin-bottom: 32px;
}

.header-content {
    text-align: center;
}

.header-title {
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 8px 0;
}

.header-subtitle {
    font-size: 18px;
    margin: 0;
    opacity: 0.9;
}

/* Статистика */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.stat-icon .material-icons {
    font-size: 28px;
}

.stat-card.stat-new .stat-icon {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.stat-card.stat-reviewed .stat-icon {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.stat-card.stat-accepted .stat-icon {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.stat-card.stat-rejected .stat-icon {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #2C3E50;
    line-height: 1;
}

.stat-label {
    font-size: 14px;
    color: #6c757d;
    margin-top: 4px;
}

/* Секция заявок */
.applications-section {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.section-title {
    font-size: 24px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0;
}

.applications-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.application-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border-left: 4px solid #D00E46;
}

.application-info {
    flex: 1;
}

.application-title {
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 12px 0;
}

.application-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #6c757d;
}

.meta-item .material-icons {
    font-size: 18px;
    color: #D00E46;
}

.application-status {
    flex-shrink: 0;
}

.badge {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-warning {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
    color: #f57c00;
    border: 1px solid #ffb74d;
}

.badge-info {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border: 1px solid #90caf9;
}

.badge-success {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    color: #16a34a;
    border: 1px solid #bbf7d0;
}

.badge-error {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    color: #dc2626;
    border: 1px solid #fecaca;
}

.badge-secondary {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    color: #6b7280;
    border: 1px solid #e2e8f0;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 60px 24px;
}

.empty-state .material-icons {
    font-size: 64px;
    color: #cbd5e1;
    margin-bottom: 16px;
}

.empty-state p {
    font-size: 18px;
    color: #6c757d;
    margin: 0 0 24px 0;
}

/* Кнопки */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 2px solid transparent;
    cursor: pointer;
    font-size: 14px;
}

.btn-primary {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(208, 14, 70, 0.3);
}

.btn-outline {
    background: white;
    color: #6c757d;
    border-color: #e9ecef;
}

.btn-outline:hover {
    background: #f8f9fa;
    color: #2C3E50;
}

/* Адаптивность */
@media (max-width: 768px) {
    .applicant-dashboard {
        padding: 16px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .application-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .application-meta {
        flex-direction: column;
        gap: 8px;
    }
}
</style>
@endsection
