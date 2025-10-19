@extends('layouts.app')

@section('title', 'Детали вакансии - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
<div class="page-header-actions">
    <a href="{{ route('hr.vacancies') }}" class="btn btn-primary">
        <span class="material-icons">arrow_back</span>
        Назад к списку
    </a>
    <a href="{{ route('hr.vacancies.edit', $vacancy) }}" class="btn btn-primary">
        <span class="material-icons">edit</span>
        Редактировать
    </a>
</div>

<div class="hr-content-grid mt-3">
    <!-- Основная информация -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">info</span>
                Основная информация
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">title</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Название</div>
                        <div class="info-value">{{ $vacancy->title }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">category</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Специализация</div>
                        <div class="info-value">{{ $vacancy->specialization->name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Тип занятости</div>
                        <div class="info-value">{{ \App\Enums\EmploymentType::safeLabel($vacancy->employment_type) }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">trending_up</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Опыт работы</div>
                        <div class="info-value">{{ \App\Enums\ExperienceLevel::safeLabel($vacancy->experience_level) }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">attach_money</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Зарплата</div>
                        <div class="info-value">
                            @if($vacancy->salary_min && $vacancy->salary_max)
                                {{ number_format($vacancy->salary_min) }} - {{ number_format($vacancy->salary_max) }} ₽
                            @elseif($vacancy->salary_min)
                                от {{ number_format($vacancy->salary_min) }} ₽
                            @elseif($vacancy->salary_max)
                                до {{ number_format($vacancy->salary_max) }} ₽
                            @else
                                По договоренности
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">location_on</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Локация</div>
                        <div class="info-value">{{ $vacancy->location }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">home_work</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Удаленная работа</div>
                        <div class="info-value">
                            @if($vacancy->is_remote)
                                <span class="badge badge-success">Да</span>
                            @else
                                <span class="badge badge-secondary">Нет</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Создана</div>
                        <div class="info-value">{{ $vacancy->created_at->format('d.m.Y H:i') }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">update</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Обновлена</div>
                        <div class="info-value">{{ $vacancy->updated_at->format('d.m.Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">analytics</span>
                Статистика заявок
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <span class="material-icons">people</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $vacancy->applications->count() }}</div>
                        <div class="stat-label">Всего заявок</div>
                    </div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon stat-new">
                        <span class="material-icons">fiber_new</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::NEW->value)->count() }}</div>
                        <div class="stat-label">Новые</div>
                    </div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon stat-reviewed">
                        <span class="material-icons">visibility</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::REVIEWED->value)->count() }}</div>
                        <div class="stat-label">Рассмотренные</div>
                    </div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon stat-accepted">
                        <span class="material-icons">check_circle</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::ACCEPTED->value)->count() }}</div>
                        <div class="stat-label">Принятые</div>
                    </div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon stat-rejected">
                        <span class="material-icons">cancel</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::REJECTED->value)->count() }}</div>
                        <div class="stat-label">Отклоненные</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Описание вакансии -->
<div class="hr-content-card">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">description</span>
            Описание вакансии
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="content-section">
            {!! nl2br(e($vacancy->description)) !!}
        </div>
    </div>
</div>

<!-- Требования и обязанности -->
<div class="hr-content-grid mt-3">
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">checklist</span>
                Требования
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-section">
                {!! nl2br(e($vacancy->requirements)) !!}
            </div>
        </div>
    </div>
    
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">work</span>
                Обязанности
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-section">
                {!! nl2br(e($vacancy->responsibilities)) !!}
            </div>
        </div>
    </div>
</div>

<!-- Причина отклонения -->
@if($vacancy->rejection_reason)
<div class="hr-content-card">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">warning</span>
            Причина отклонения
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="rejection-content">
            <div class="rejection-icon">
                <span class="material-icons">error</span>
            </div>
            <div class="rejection-text">
                {{ $vacancy->rejection_reason }}
            </div>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
.hr-content-card-body {
    margin: 10px;
}
/* Стили для страницы просмотра вакансии */
.page-header {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 24px;
    box-shadow: 0 8px 32px rgba(208, 14, 70, 0.3);
}

.page-header-content {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 20px;
}

.page-header-icon {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.page-header-icon .material-icons {
    font-size: 32px;
    color: white;
}

.page-header-text {
    flex: 1;
}

.page-header-title {
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: white;
}

.page-header-subtitle {
    font-size: 16px;
    margin: 0;
    color: rgba(255, 255, 255, 0.8);
}

.page-header-status {
    display: flex;
    align-items: center;
}

.page-header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.hr-content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .hr-content-grid {
        grid-template-columns: 1fr;
    }
}

/* Информационная сетка */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin: 15px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border-left: 4px solid #D00E46;
}

.info-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.info-icon .material-icons {
    font-size: 24px;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 12px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: #2C3E50;
    line-height: 1.4;
}

/* Статистика */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 16px;
    margin: 10px;
}

.stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.stat-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 12px;
}

.stat-icon .material-icons {
    font-size: 24px;
}

.stat-icon.stat-new {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.stat-icon.stat-reviewed {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.stat-icon.stat-accepted {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.stat-icon.stat-rejected {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Секции контента */
.content-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    padding: 24px;
    border-left: 4px solid #D00E46;
    line-height: 1.6;
    color: #2C3E50;
    font-size: 15px;
    overflow: hidden;
}

/* Причина отклонения */
.rejection-content {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-radius: 12px;
    border: 1px solid #fecaca;
}

.rejection-icon {
    width: 48px;
    height: 48px;
    background: #dc2626;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.rejection-icon .material-icons {
    font-size: 24px;
}

.rejection-text {
    flex: 1;
    color: #991b1b;
    font-size: 15px;
    line-height: 1.6;
    font-weight: 500;
}

/* Кнопки действий */
.action-buttons {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.action-form {
    margin: 0;
    display: inline-block;
}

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
    box-shadow: 0 2px 4px rgba(208, 14, 70, 0.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #8B0000 0%, #D00E46 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(208, 14, 70, 0.3);
}

.btn-outline {
    background: white;
    color: #6c757d;
    border-color: #e9ecef;
}

.btn-outline:hover {
    background: #f8f9fa;
    color: #2C3E50;
    border-color: #dee2e6;
}

.btn-error {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    color: #dc2626;
    border-color: #fecaca;
    box-shadow: 0 2px 4px rgba(220, 38, 38, 0.1);
}

.btn-error:hover {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #b91c1c;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(220, 38, 38, 0.2);
}

/* Бейджи */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-success {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    color: #16a34a;
    border: 1px solid #bbf7d0;
}

.badge-secondary {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    color: #6b7280;
    border: 1px solid #e2e8f0;
}

/* Адаптивность */
@media (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .page-header-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .page-header-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush
@endsection