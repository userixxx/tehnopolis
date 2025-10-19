@extends('layouts.app')

@section('title', 'Банк резюме - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
<div class="page-header">
    <div class="page-header-content">
        <div class="page-header-icon">
            <span class="material-icons">folder_shared</span>
        </div>
        <div class="page-header-text">
            <h1 class="page-header-title">Банк резюме</h1>
            <p class="page-header-subtitle">Кандидаты из всех компаний платформы</p>
        </div>
        <div class="page-header-count">
            <span class="count-number">{{ $applications->total() }}</span>
            <span class="count-label">кандидатов</span>
        </div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('hr.dashboard') }}" class="btn btn-outline" style="color: white;">
            <span class="material-icons">arrow_back</span>
            Назад в панель
        </a>
    </div>
</div>

<!-- Фильтры -->
<div class="filters-card">
    <div class="filters-header">
        <div class="filters-icon">
            <span class="material-icons">filter_list</span>
        </div>
        <h3 class="filters-title">Фильтры и поиск</h3>
    </div>
    <form method="GET" action="{{ route('hr.resume-bank') }}" class="filters-form">
        <div class="filters-grid">
            <div class="filter-group">
                <label for="search" class="filter-label">Поиск</label>
                <input type="text" name="search" id="search" class="filter-input" 
                       value="{{ request('search') }}" placeholder="Имя, email или навыки">
            </div>
            
            <div class="filter-group">
                <label for="specialization" class="filter-label">Специализация</label>
                <input type="text" name="specialization" id="specialization" class="filter-input" 
                       value="{{ request('specialization') }}" placeholder="Например: IT, HR">
            </div>
            
            <div class="filter-group">
                <label for="university" class="filter-label">ВУЗ</label>
                <input type="text" name="university" id="university" class="filter-input" 
                       value="{{ request('university') }}" placeholder="Название ВУЗа">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">search</span>
                    Поиск
                </button>
                <a href="{{ route('hr.resume-bank') }}" class="btn btn-outline">
                    <span class="material-icons">clear</span>
                    Сбросить
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Список кандидатов -->
@if($applications->count() > 0)
    <div class="applications-table-container">
        <table class="applications-table">
            <thead>
                <tr>
                    <th>Кандидат</th>
                    <th>Вакансия</th>
                    <th>Компания</th>
                    <th>Специализация</th>
                    <th>Статус</th>
                    <th>AI %</th>
                    <th>Резюме</th>
                    <th>Добавлен</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $application)
                    <tr>
                        <td>
                            <div class="candidate-info">
                                <div class="candidate-avatar">
                                    <span class="material-icons">person</span>
                                </div>
                                <div class="candidate-details">
                                    <div class="candidate-name">{{ $application->full_name }}</div>
                                    <div class="candidate-meta">
                                        <div class="meta-item">
                                            <span class="material-icons">email</span>
                                            <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
                                        </div>
                                        @if($application->phone)
                                        <div class="meta-item">
                                            <span class="material-icons">phone</span>
                                            <a href="tel:{{ $application->phone }}">{{ $application->phone }}</a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vacancy-info">
                                <div class="vacancy-title">{{ Str::limit($application->vacancy->title, 30) }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="company-info">
                                <div class="company-name">{{ $application->vacancy->company->name }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="specialization-info">
                                <span class="specialization-name">{{ $application->vacancy->specialization->name }}</span>
                            </div>
                        </td>
                        <td>
                            @if($application->jobOffer && $application->jobOffer->status->value === 'rejected')
                                <span class="badge badge-error">Отказался от оффера</span>
                            @else
                                <span class="badge {{ \App\Enums\ApplicationStatus::from($application->status)->badgeClass() }}">
                                    {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if(!is_null($application->ai_procent))
                                <span class="badge" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color:#16a34a; border:1px solid #bbf7d0;">{{ $application->ai_procent }}%</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($application->resume_path)
                                <div class="resume-info">
                                    <div class="resume-icon">
                                        <span class="material-icons">picture_as_pdf</span>
                                    </div>
                                    <div class="resume-actions">
                                        <a href="{{ route('hr.applications.resume', $application) }}" 
                                           target="_blank" class="btn btn-outline btn-sm">
                                            <span class="material-icons">download</span>
                                            Скачать
                                        </a>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">Нет файла</span>
                            @endif
                        </td>
                        <td>
                            <span class="time-badge">
                                <span class="material-icons">schedule</span>
                                {{ $application->created_at->diffForHumans() }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button type="button" class="btn-action btn-view" 
                                        onclick="showCandidateModal({{ $application->id }})" title="Просмотр">
                                    <span class="material-icons">visibility</span>
                                </button>
                                
                                <a href="mailto:{{ $application->email }}" class="btn-action btn-email" title="Написать email">
                                    <span class="material-icons">email</span>
                                </a>
                                
                                @if($application->phone)
                                    <a href="tel:{{ $application->phone }}" class="btn-action btn-phone" title="Позвонить">
                                        <span class="material-icons">phone</span>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Пагинация -->
    <div class="pagination-container">
        {{ $applications->links() }}
    </div>
@else
    <!-- Пустое состояние -->
    <div class="empty-state">
        <div class="empty-state-icon">
            <span class="material-icons">folder_open</span>
        </div>
        <h3 class="empty-state-title">Банк резюме пуст</h3>
        <p class="empty-state-text">В банке резюме пока нет кандидатов со статусами "Отклоненные", "Архив" или "Отказались от оффера"</p>
    </div>
@endif

<!-- Модальное окно для просмотра кандидата -->
<div id="candidateModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeCandidateModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <span class="material-icons">person</span>
                Просмотр кандидата
            </h3>
            <button type="button" class="modal-close" onclick="closeCandidateModal()">
                <span class="material-icons">close</span>
            </button>
        </div>
        <div class="modal-body" id="candidateModalBody">
            <!-- Контент будет загружен через AJAX -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeCandidateModal()">
                Закрыть
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showCandidateModal(applicationId) {
    // Здесь можно добавить AJAX запрос для получения детальной информации
    // Пока просто показываем модальное окно
    document.getElementById('candidateModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCandidateModal() {
    document.getElementById('candidateModal').style.display = 'none';
    document.body.style.overflow = '';
}

// Закрытие по Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('candidateModal');
        if (modal && modal.style.display === 'flex') {
            closeCandidateModal();
        }
    }
});
</script>

<style>
/* Стили для страницы банка резюме */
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

.filter-input {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    background: white;
}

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

/* Информация о кандидате */
.candidate-info {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    min-width: 200px;
}

.candidate-avatar {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    border: 2px solid #e9ecef;
    flex-shrink: 0;
}

.candidate-details {
    flex: 1;
}

.candidate-name {
    font-weight: 600;
    color: #2C3E50;
    font-size: 16px;
    margin-bottom: 8px;
}

.candidate-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6c757d;
}

.meta-item .material-icons {
    font-size: 16px;
    color: #D00E46;
}

.meta-item a {
    color: #D00E46;
    text-decoration: none;
    font-weight: 500;
}

.meta-item a:hover {
    text-decoration: underline;
}

/* Информация о вакансии */
.vacancy-info {
    min-width: 150px;
}

.vacancy-title {
    font-weight: 500;
    color: #2C3E50;
    font-size: 14px;
}

/* Информация о компании */
.company-info {
    min-width: 150px;
}

.company-name {
    font-weight: 500;
    color: #6c757d;
    font-size: 14px;
}

/* Специализация */
.specialization-info {
    display: flex;
    align-items: center;
}

.specialization-name {
    font-weight: 500;
    color: #2C3E50;
    font-size: 14px;
}

/* Резюме */
.resume-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.resume-icon {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.resume-icon .material-icons {
    font-size: 16px;
}

.resume-actions {
    display: flex;
    gap: 8px;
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

.btn-email {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    color: #16a34a;
    border-color: #bbf7d0;
    box-shadow: 0 2px 4px rgba(22, 163, 74, 0.1);
}

.btn-email:hover {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    color: #15803d;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(22, 163, 74, 0.2);
}

.btn-phone {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
    color: #f57c00;
    border-color: #ffb74d;
    box-shadow: 0 2px 4px rgba(245, 124, 0, 0.1);
}

.btn-phone:hover {
    background: linear-gradient(135deg, #ffcc80 0%, #ffb74d 100%);
    color: #ef6c00;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(245, 124, 0, 0.2);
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

.badge-error {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    color: #dc2626;
    border: 1px solid #fecaca;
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
    margin: 0;
    line-height: 1.5;
}

/* Модальное окно */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.2s ease-out;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.modal-content {
    position: relative;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    animation: slideUp 0.3s ease-out;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px;
    border-bottom: 1px solid #e9ecef;
}

.modal-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
}

.modal-title .material-icons {
    color: #D00E46;
}

.modal-close {
    background: none;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    color: #6c757d;
}

.modal-close:hover {
    background: #f8f9fa;
    color: #2C3E50;
}

.modal-body {
    padding: 24px;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 24px;
    border-top: 1px solid #e9ecef;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        transform: translateY(30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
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
        min-width: 800px;
    }
    
    .action-buttons {
        flex-wrap: wrap;
        gap: 4px;
    }
}
</style>
@endpush
@endsection