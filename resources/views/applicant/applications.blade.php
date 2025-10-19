@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
<div class="applicant-applications">
    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="header-title">Мои заявки</h1>
            <p class="header-subtitle">Всего: {{ $applications->total() }}</p>
        </div>
        <a href="{{ route('applicant.dashboard') }}" class="btn btn-outline">
            <span class="material-icons">arrow_back</span>
            Назад
        </a>
    </div>

    <!-- Фильтры -->
    <div class="filters-card">
        <form method="GET" action="{{ route('applicant.applications') }}" class="filters-form">
            <div class="filter-group">
                <label for="status" class="filter-label">Статус</label>
                <select name="status" id="status" class="filter-select">
                    <option value="">Все статусы</option>
                    @foreach(\App\Enums\ApplicationStatus::options() as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <span class="material-icons">filter_list</span>
                Применить
            </button>
            
            <a href="{{ route('applicant.applications') }}" class="btn btn-outline">
                <span class="material-icons">clear</span>
                Сбросить
            </a>
        </form>
    </div>

    <!-- Список заявок -->
    @if($applications->count() > 0)
        <div class="applications-list">
            @foreach($applications as $application)
                <div class="application-card">
                    <div class="application-header">
                        <h3 class="application-title">{{ $application->vacancy->title }}</h3>
                        <span class="badge {{ \App\Enums\ApplicationStatus::from($application->status)->badgeClass() }}">
                            {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                        </span>
                    </div>
                    
                    <div class="application-body">
                        <div class="application-meta">
                            <div class="meta-item">
                                <span class="material-icons">business</span>
                                <span>{{ $application->vacancy->company->name }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="material-icons">category</span>
                                <span>{{ $application->vacancy->specialization->name }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="material-icons">schedule</span>
                                <span>Подана {{ $application->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="material-icons">event</span>
                                <span>Прошло {{ $application->created_at->diffInDays(now()) }} дней</span>
                            </div>
                        </div>
                        
                        @if($application->jobOffer && $application->jobOffer->isSent())
                            <div class="offer-info">
                                <div class="offer-icon">
                                    <span class="material-icons">mail</span>
                                </div>
                                <div class="offer-content">
                                    <strong>Вам отправлен оффер!</strong>
                                    <p>Предложенная зарплата: {{ number_format($application->jobOffer->salary_gross, 0, ',', ' ') }} ₽</p>
                                    <p class="offer-date">Отправлен: {{ $application->jobOffer->sent_at->format('d.m.Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Пагинация -->
        <div class="pagination-container">
            {{ $applications->links() }}
        </div>
    @else
        <div class="empty-state">
            <span class="material-icons">description</span>
            <p>Заявки не найдены</p>
            <a href="{{ route('vacancies') }}" class="btn btn-primary">
                Найти вакансии
            </a>
        </div>
    @endif
</div>

<style>
.applicant-applications {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
}

/* Заголовок */
.page-header {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.header-content {
    flex: 1;
}

.header-title {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 8px 0;
}

.header-subtitle {
    font-size: 16px;
    margin: 0;
    opacity: 0.9;
    margin-right: 20px;
}

/* Фильтры */
.filters-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.filters-form {
    display: flex;
    gap: 16px;
    align-items: flex-end;
}

.filter-group {
    flex: 1;
}

.filter-label {
    display: block;
    font-weight: 600;
    color: #2C3E50;
    font-size: 14px;
    margin-bottom: 8px;
}

.filter-select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.filter-select:focus {
    outline: none;
    border-color: #D00E46;
}

/* Список заявок */
.applications-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 24px;
}

.application-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
}

.application-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.application-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e9ecef;
}

.application-title {
    font-size: 20px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0;
}

.application-body {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.application-meta {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #6c757d;
}

.meta-item .material-icons {
    font-size: 20px;
    color: #D00E46;
}

/* Информация об оффере */
.offer-info {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px;
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border-radius: 8px;
    border-left: 4px solid #1976d2;
}

.offer-icon {
    width: 48px;
    height: 48px;
    background: #1976d2;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.offer-icon .material-icons {
    font-size: 24px;
}

.offer-content {
    flex: 1;
}

.offer-content strong {
    display: block;
    font-size: 16px;
    color: #1565c0;
    margin-bottom: 8px;
}

.offer-content p {
    margin: 4px 0;
    font-size: 14px;
    color: #2C3E50;
}

.offer-date {
    font-size: 13px;
    color: #6c757d;
}

/* Бейджи */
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

/* Пагинация */
.pagination-container {
    display: flex;
    justify-content: center;
    padding: 24px;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 80px 24px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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
    background: transparent;
    color: white;
    border-color: white;
}

.btn-outline:hover {
    background: rgba(255, 255, 255, 0.1);
}

.filters-card .btn-outline {
    background: white;
    color: #6c757d;
    border-color: #e9ecef;
}

.filters-card .btn-outline:hover {
    background: #f8f9fa;
    color: #2C3E50;
}

/* Адаптивность */
@media (max-width: 768px) {
    .applicant-applications {
        padding: 16px;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .filters-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filters-form .btn {
        width: 100%;
        justify-content: center;
    }
    
    .application-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .application-meta {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
