@extends('layouts.app')

@section('title', 'Мои вакансии - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
    <div class="page-header-actions">
        <a href="{{ route('hr.dashboard') }}" class="btn btn-primary" style="color: white;">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
        </a>
        <a href="{{ route('hr.vacancies.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Создать вакансию
        </a>
    </div>

<!-- Фильтры -->
<div class="filters-card mt-3">
    <div class="filters-header">
        <h3 class="filters-title">Фильтры и поиск</h3>
    </div>
    <form method="GET" action="{{ route('hr.vacancies') }}" class="filters-form">
        <div class="filters-grid">
            <div class="filter-group">
                <label for="status" class="filter-label">Статус</label>
                <select name="status" id="status" class="filter-select">
                    <option value="">Все статусы</option>
                    @foreach(\App\Enums\VacancyStatus::options() as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label for="specialization_id" class="filter-label">Специализация</label>
                <select name="specialization_id" id="specialization_id" class="filter-select">
                    <option value="">Все специализации</option>
                    @foreach($specializations as $specialization)
                        <option value="{{ $specialization->id }}" {{ request('specialization_id') == $specialization->id ? 'selected' : '' }}>
                            {{ $specialization->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label for="search" class="filter-label">Поиск</label>
                <input type="text" name="search" id="search" class="filter-input" 
                       value="{{ request('search') }}" placeholder="Название или описание">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">search</span>
                    Поиск
                </button>
                <a href="{{ route('hr.vacancies') }}" class="btn btn-outline">
                    <span class="material-icons">clear</span>
                    Сбросить
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Список вакансий -->
@if($vacancies->count() > 0)
    <div class="applications-table-container">
        <table class="applications-table">
            <thead>
                <tr>
                    <th>Вакансия</th>
                    <th>Специализация</th>
                    <th>Статус</th>
                    <th>Заявки</th>
                    <th>Создана</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vacancies as $vacancy)
                    <tr>
                        <td>
                            <div class="vacancy-info">
                                <div class="vacancy-title">
                                    <a href="{{ route('hr.vacancies.show', $vacancy) }}" class="vacancy-link">
                                        {{ Str::limit($vacancy->title, 50) }}
                                    </a>
                                </div>
                                @if($vacancy->description)
                                    <div class="vacancy-description">
                                        {{ Str::limit(strip_tags($vacancy->description), 80) }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="specialization-info">
                                <span class="specialization-name">{{ $vacancy->specialization->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ \App\Enums\VacancyStatus::from($vacancy->status)->badgeClass() }}">
                                {{ \App\Enums\VacancyStatus::from($vacancy->status)->label() }}
                            </span>
                        </td>
                        <td>
                            <div class="applications-count">
                                <span class="count-badge">
                                    <span class="material-icons">people</span>
                                    {{ $vacancy->applications->count() }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="time-badge">
                                <span class="material-icons">schedule</span>
                                {{ $vacancy->created_at->diffForHumans() }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('hr.vacancies.show', $vacancy) }}" 
                                   class="btn-action btn-view" title="Просмотр">
                                    <span class="material-icons">visibility</span>
                                </a>
                                
                                @if($vacancy->status !== \App\Enums\VacancyStatus::ARCHIVED->value)
                                    <a href="{{ route('hr.vacancies.edit', $vacancy) }}" 
                                       class="btn-action btn-edit" title="Редактировать">
                                        <span class="material-icons">edit</span>
                                    </a>
                                @endif
                                
                                @if($vacancy->status === \App\Enums\VacancyStatus::ARCHIVED->value)
                                    <form action="{{ route('hr.vacancies.restore', $vacancy) }}" method="POST" 
                                          class="action-form">
                                        @csrf
                                        <button type="submit" class="btn-action btn-success" 
                                                title="Восстановить из архива"
                                                onclick="return confirm('Вернуть вакансию из архива?')">
                                            <span class="material-icons">restore</span>
                                        </button>
                                    </form>
                                @endif
                                
                                <form action="{{ route('hr.vacancies.delete', $vacancy) }}" method="POST" 
                                      class="action-form"
                                      onsubmit="return confirm('Вы уверены, что хотите удалить эту вакансию?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-error" title="Удалить">
                                        <span class="material-icons">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Пагинация -->
    <div class="pagination-container">
        {{ $vacancies->links() }}
    </div>
@else
    <!-- Пустое состояние -->
    <div class="empty-state">
        <div class="empty-state-icon">
            <span class="material-icons">work_off</span>
        </div>
        <h3 class="empty-state-title">У вас пока нет вакансий</h3>
        <p class="empty-state-text">Создайте первую вакансию, чтобы начать привлекать кандидатов</p>
        <a href="{{ route('hr.vacancies.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Создать первую вакансию
        </a>
    </div>
@endif

@push('styles')
<style>
/* Стили для страницы вакансий */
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

.page-header-count {
    text-align: center;
    background: rgba(255, 255, 255, 0.15);
    padding: 16px 24px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
}

.count-number {
    display: block;
    font-size: 28px;
    font-weight: 700;
    color: white;
    line-height: 1;
}

.count-label {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.8);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.page-header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

/* Фильтры */
.filters-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 24px;
    overflow: hidden;
}

.filters-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px 24px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 12px;
}

.filters-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.filters-icon .material-icons {
    font-size: 20px;
}

.filters-title {
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0;
}

.filters-form {
    padding: 24px;
}

.filters-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 20px;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.filter-label {
    font-weight: 600;
    color: #2C3E50;
    font-size: 14px;
}

.filter-select,
.filter-input {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    background: white;
}

.filter-select:focus,
.filter-input:focus {
    outline: none;
    border-color: #D00E46;
    box-shadow: 0 0 0 3px rgba(208, 14, 70, 0.1);
}

.filter-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

/* Таблица */
.applications-table-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 24px;
}

.applications-table {
    width: 100%;
    border-collapse: collapse;
}

.applications-table thead {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.applications-table th {
    padding: 20px 24px;
    text-align: left;
    font-weight: 600;
    color: #2C3E50;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e9ecef;
}

.applications-table td {
    padding: 20px 24px;
    border-bottom: 1px solid #f1f3f4;
    vertical-align: top;
}

.applications-table tbody tr:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #f1f3f4 100%);
}

/* Информация о вакансии */
.vacancy-info {
    min-width: 200px;
}

.vacancy-title {
    font-weight: 600;
    color: #2C3E50;
    margin-bottom: 4px;
}

.vacancy-link {
    color: #D00E46;
    text-decoration: none;
    font-size: 16px;
    transition: color 0.2s ease;
}

.vacancy-link:hover {
    color: #8B0000;
    text-decoration: underline;
}

.vacancy-description {
    font-size: 13px;
    color: #6c757d;
    line-height: 1.4;
}

/* Специализация */
.specialization-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.specialization-name {
    font-weight: 500;
    color: #2C3E50;
    font-size: 14px;
}

/* Количество заявок */
.applications-count {
    display: flex;
    align-items: center;
}

.count-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #90caf9;
}

.count-badge .material-icons {
    font-size: 16px;
}

/* Время */
.time-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6c757d;
    font-size: 13px;
    font-weight: 500;
}

.time-badge .material-icons {
    font-size: 16px;
    color: #D00E46;
}

/* Кнопки действий */
.action-buttons {
    display: flex;
    gap: 8px;
    align-items: center;
}

.action-form {
    margin: 0;
    display: inline-block;
}

.btn-action {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    border: none;
    background: none;
}

.btn-view {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border-color: #90caf9;
    box-shadow: 0 2px 4px rgba(25, 118, 210, 0.1);
}

.btn-view:hover {
    background: linear-gradient(135deg, #bbdefb 0%, #90caf9 100%);
    color: #1565c0;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(25, 118, 210, 0.2);
}

.btn-edit {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
    color: #f57c00;
    border-color: #ffb74d;
    box-shadow: 0 2px 4px rgba(245, 124, 0, 0.1);
}

.btn-edit:hover {
    background: linear-gradient(135deg, #ffcc80 0%, #ffb74d 100%);
    color: #ef6c00;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(245, 124, 0, 0.2);
}

.btn-success {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    color: #16a34a;
    border-color: #bbf7d0;
    box-shadow: 0 2px 4px rgba(22, 163, 74, 0.1);
}

.btn-success:hover {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    color: #15803d;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(22, 163, 74, 0.2);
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

/* Пагинация */
.pagination-container {
    display: flex;
    justify-content: center;
    padding: 24px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.pagination {
    display: flex;
    gap: 8px;
    align-items: center;
}

.pagination .page-link {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    color: #6c757d;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
    background: white;
}

.pagination .page-link:hover {
    background: #D00E46;
    color: white;
    border-color: #D00E46;
}

.pagination .page-item.active .page-link {
    background: #D00E46;
    color: white;
    border-color: #D00E46;
}

.pagination .page-item.disabled .page-link {
    background: #f8f9fa;
    color: #adb5bd;
    border-color: #e9ecef;
    cursor: not-allowed;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 80px 24px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: #6c757d;
}

.empty-state-icon .material-icons {
    font-size: 40px;
}

.empty-state-title {
    font-size: 24px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 12px 0;
}

.empty-state-text {
    font-size: 16px;
    color: #6c757d;
    margin: 0 0 32px 0;
    line-height: 1.5;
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
    
    .filters-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .filter-actions {
        flex-direction: column;
    }
    
    .filter-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .applications-table-container {
        overflow-x: auto;
    }
    
    .applications-table {
        min-width: 600px;
    }
    
    .action-buttons {
        flex-wrap: wrap;
        gap: 4px;
    }
}
</style>
@endpush
@endsection