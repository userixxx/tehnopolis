@extends('layouts.app')

@section('title', 'HR-панель - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<div class="hr-header">
    <h1 class="hr-title">HR-панель</h1>
    <div class="hr-actions">
        <a href="{{ route('hr.vacancies.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Создать вакансию
        </a>
        <a href="{{ route('hr.vacancies') }}" class="btn btn-secondary">
            <span class="material-icons">work</span>
            Мои вакансии
        </a>
        <a href="{{ route('hr.resume-bank') }}" class="btn btn-outline">
            <span class="material-icons">folder_open</span>
            Банк резюме
        </a>
        <a href="{{ route('hr.requests') }}" class="btn btn-outline">
            <span class="material-icons">school</span>
            Заявки на стажировку
        </a>
    </div>
</div>

<!-- Новые отклики -->
<div class="new-applications-card">
    <div class="new-applications-header">
        <div class="new-applications-icon">
            <span class="material-icons">inbox</span>
        </div>
        <h3 class="new-applications-title">Новые отклики</h3>
        <span class="new-applications-count">{{ $newApplications->total() }}</span>
    </div>
    <div class="new-applications-content">
        @if($newApplications->count() > 0)
            <div class="applications-table-container">
                <table class="applications-table">
                    <thead>
                        <tr>
                            <th>Кандидат</th>
                            <th>Вакансия</th>
                            <th>Время подачи</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($newApplications as $application)
                            <tr>
                                <td>
                                    <div class="applicant-info">
                                        <div class="applicant-avatar">
                                            <span class="material-icons">person</span>
                                        </div>
                                        <div class="applicant-details">
                                            <strong>{{ $application->full_name }}</strong>
                                            <small>{{ $application->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="vacancy-info">
                                        <span class="vacancy-title">{{ Str::limit($application->vacancy->title, 30) }}</span>
                                        <small class="vacancy-company">{{ $application->vacancy->company->name }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="time-badge">
                                        <span class="time-icon">
                                            <span class="material-icons">schedule</span>
                                        </span>
                                        <span class="time-text">{{ $application->created_at->diffForHumans() }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-warning">
                                        {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('hr.applications.show', $application->id) }}" 
                                           class="btn-action btn-view" 
                                           title="Просмотр">
                                            <span class="material-icons">visibility</span>
                                        </a>
                                        <a href="mailto:{{ $application->email }}" 
                                           class="btn-action btn-email" 
                                           title="Написать email">
                                            <span class="material-icons">email</span>
                                        </a>
                                        @if($application->phone)
                                            <a href="tel:{{ $application->phone }}" 
                                               class="btn-action btn-phone" 
                                               title="Позвонить">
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
            <div class="applications-pagination">
                {{ $newApplications->links() }}
            </div>
            
            <div class="new-applications-footer">
                <a href="{{ route('hr.applications') }}" class="btn btn-outline">
                    <span class="material-icons">list</span>
                    Все отклики
                </a>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-icons">inbox</span>
                </div>
                <h4 class="empty-state-title">Нет новых откликов</h4>
                <p class="empty-state-text">Новые отклики на ваши вакансии будут отображаться здесь</p>
            </div>
        @endif
    </div>
</div>


<!-- График откликов -->
<div class="applications-chart-card">
    <div class="applications-chart-header">
        <div class="applications-chart-icon">
            <span class="material-icons">show_chart</span>
        </div>
        <h3 class="applications-chart-title">Статистика</h3>
        <span class="applications-chart-subtitle">За последние 30 дней</span>
    </div>
    <div class="applications-chart-content">
        <canvas id="applicationsChart" width="400" height="200"></canvas>
    </div>
</div>


<!-- Информация о компании -->
<div class="company-info-card">
    <div class="company-info-header">
        <div class="company-info-icon">
            <span class="material-icons">business</span>
        </div>
        <h3 class="company-info-title">{{ $company->name }}</h3>
    </div>
    <div class="company-info-content">
        <div class="company-info-item">
            <span class="company-info-label">Платформа</span>
            <span class="company-info-value">{{ $company->platform->name }}</span>
        </div>
        <div class="company-info-item">
            <span class="company-info-label">Статус</span>
            <span class="company-info-value">
                <span class="badge badge-{{ $company->status === 'approved' ? 'success' : 'warning' }}">
                    {{ $company->status === 'approved' ? 'Одобрена' : 'На модерации' }}
                </span>
            </span>
        </div>
        <div class="company-info-item">
            <span class="company-info-label">Описание</span>
            <span class="company-info-value">{{ Str::limit($company->description, 100) }}</span>
        </div>
        <div class="company-info-item">
            <span class="company-info-label">Доступ к банку резюме</span>
            <span class="company-info-value">
                @php
                    $latestRequest = $company->getLatestResumeBankAccessRequest();
                @endphp
                @if(!$latestRequest)
                    <span class="badge badge-secondary">Не запрашивался</span>
                @elseif($latestRequest->isPending())
                    <span class="badge badge-warning">Запрос отправлен</span>
                @elseif($latestRequest->isApproved())
                    <span class="badge badge-success">Одобрен</span>
                @elseif($latestRequest->isRejected())
                    <span class="badge badge-error">Отклонен</span>
                @endif
            </span>
        </div>
    </div>
</div>

<!-- Доступ к банку резюме -->
@if(!$company->hasResumeBankAccess())
<div class="resume-bank-access-card">
    <div class="resume-bank-access-header">
        <div class="resume-bank-access-icon">
            <span class="material-icons">folder_open</span>
        </div>
        <h3 class="resume-bank-access-title">Доступ к банку резюме</h3>
    </div>
    <div class="resume-bank-access-content mb-4">
        @php
            $latestRequest = $company->getLatestResumeBankAccessRequest();
        @endphp
        @if(!$latestRequest)
            <p class="resume-bank-access-text">У вас нет доступа к общему банку резюме. Запросите доступ у администратора для просмотра резюме всех кандидатов.</p>
            <form action="{{ route('hr.resume-bank.request-access') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">request_quote</span>
                    Запросить доступ к банку резюме
                </button>
            </form>
        @elseif($latestRequest->isPending())
            <p class="resume-bank-access-text">Ваш запрос на доступ к банку резюме отправлен и ожидает рассмотрения администратором.</p>
            <div class="resume-bank-access-info">
                <span class="material-icons">schedule</span>
                Запрос отправлен {{ $latestRequest->created_at->format('d.m.Y в H:i') }}
            </div>
        @elseif($latestRequest->isRejected())
            <p class="resume-bank-access-text">Ваш запрос на доступ к банку резюме был отклонен.</p>
            @if($latestRequest->rejection_reason)
                <div class="resume-bank-access-reason">
                    <strong>Причина:</strong> {{ $latestRequest->rejection_reason }}
                </div>
            @endif
            <form action="{{ route('hr.resume-bank.request-access') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">refresh</span>
                    Отправить запрос повторно
                </button>
            </form>
        @endif
    </div>
</div>
@endif
<!-- Статистика -->
<div class="hr-stats-grid">
    <!-- Вакансии -->
    <div class="hr-stat-card">
        <div class="hr-stat-card-header">
            <div class="hr-stat-card-icon">
                <span class="material-icons">work</span>
            </div>
            <h3 class="hr-stat-card-title">Вакансии</h3>
        </div>
        <div class="hr-stat-card-content">
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['vacancies']['total'] }}</span>
                <div class="hr-stat-label">Всего</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['vacancies']['published'] }}</span>
                <div class="hr-stat-label">Опубликовано</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['vacancies']['pending'] }}</span>
                <div class="hr-stat-label">На модерации</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['vacancies']['rejected'] }}</span>
                <div class="hr-stat-label">Отклонено</div>
            </div>
        </div>
    </div>

    <!-- Заявки -->
    <div class="hr-stat-card">
        <div class="hr-stat-card-header">
            <div class="hr-stat-card-icon">
                <span class="material-icons">description</span>
            </div>
            <h3 class="hr-stat-card-title">Заявки соискателей</h3>
        </div>
        <div class="hr-stat-card-content">
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['applications']['total'] }}</span>
                <div class="hr-stat-label">Всего</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['applications']['new'] }}</span>
                <div class="hr-stat-label">Новые</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['applications']['reviewed'] }}</span>
                <div class="hr-stat-label">Рассмотрено</div>
            </div>
            <div class="hr-stat-item">
                <span class="hr-stat-number">{{ $stats['applications']['accepted'] }}</span>
                <div class="hr-stat-label">Принято</div>
            </div>
        </div>
    </div>
</div>

<!-- Последние вакансии и заявки -->
<div class="hr-content-grid">
    <!-- Последние вакансии -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">work</span>
                Последние вакансии
            </h3>
            <a href="{{ route('hr.vacancies') }}" class="hr-content-card-action">
                Все вакансии
            </a>
        </div>
        
        @if($recentVacancies->count() > 0)
            <div class="hr-table-responsive">
                <table class="hr-table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Специализация</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentVacancies as $vacancy)
                            <tr>
                                <td>
                                    <a href="{{ route('hr.vacancies.show', $vacancy) }}">
                                        {{ Str::limit($vacancy->title, 30) }}
                                    </a>
                                </td>
                                <td>{{ $vacancy->specialization->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $vacancy->status === 'published' ? 'success' : ($vacancy->status === 'pending' ? 'warning' : 'error') }}">
                                        {{ $vacancy->status === 'published' ? 'Опубликована' : ($vacancy->status === 'pending' ? 'На модерации' : 'Отклонена') }}
                                    </span>
                                </td>
                                <td>{{ $vacancy->created_at->format('d.m.Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="hr-empty-state">
                <div class="hr-empty-state-icon">
                    <span class="material-icons">work</span>
                </div>
                <p class="hr-empty-state-text">Вакансии не найдены</p>
            </div>
        @endif
    </div>

    <!-- Последние заявки -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">description</span>
                Последние заявки
            </h3>
            <a href="{{ route('hr.applications') }}" class="hr-content-card-action">
                Все заявки
            </a>
        </div>
        
        @if($recentApplications->count() > 0)
            <div class="hr-table-responsive">
                <table class="hr-table">
                    <thead>
                        <tr>
                            <th>Соискатель</th>
                            <th>Вакансия</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentApplications as $application)
                            <tr>
                                <td>
                                    <a href="{{ route('hr.applications.show', $application) }}">
                                        {{ $application->full_name }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($application->vacancy->title, 25) }}</td>
                                <td>
                                    <span class="badge {{ \App\Enums\ApplicationStatus::from($application->status)->badgeClass() }}">
                                        {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at->format('d.m.Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="hr-empty-state">
                <div class="hr-empty-state-icon">
                    <span class="material-icons">description</span>
                </div>
                <p class="hr-empty-state-text">Заявки не найдены</p>
            </div>
        @endif
    </div>
</div>

<!-- Приглашенные кандидаты -->
<div class="hr-content-card" style="margin-top: 32px;">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">how_to_reg</span>
            Приглашенные кандидаты
        </h3>
        <a href="{{ route('hr.applications') }}?status=accepted" class="hr-content-card-action">
            Все приглашенные
        </a>
    </div>
    
    @php
        $invitedApplications = \App\Models\Application::whereHas('vacancy', function($q) use ($company) {
            $q->where('company_id', $company->id);
        })
        ->where('status', 'accepted')
        ->with(['vacancy', 'jobOffer'])
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();
    @endphp
    
    @if($invitedApplications->count() > 0)
        <div class="applications-table-container">
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Кандидат</th>
                        <th>Вакансия</th>
                        <th>Приглашен</th>
                        <th>Статус оффера</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invitedApplications as $application)
                        <tr>
                            <td>
                                <div class="applicant-info">
                                    <div class="applicant-avatar">
                                        <span class="material-icons">person</span>
                                    </div>
                                    <div class="applicant-details">
                                        <div class="applicant-name">{{ $application->full_name }}</div>
                                        <div class="applicant-meta">{{ $application->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="vacancy-info">
                                    <div class="vacancy-title">{{ Str::limit($application->vacancy->title, 30) }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="time-badge">
                                    <span class="material-icons">schedule</span>
                                    {{ $application->processed_at ? $application->processed_at->diffForHumans() : 'Давно' }}
                                </span>
                            </td>
                            <td>
                                @if($application->jobOffer)
                                    <span class="badge {{ $application->jobOffer->status->badgeClass() }}">
                                        {{ $application->jobOffer->status->label() }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary">Оффер не отправлен</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('hr.applications.show', $application->id) }}" class="btn-action btn-view" title="Просмотр">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    @if(!$application->jobOffer)
                                        <button type="button" class="btn-action btn-primary" onclick="showOfferModal({{ $application->id }}, '{{ $application->full_name }}', '{{ $application->vacancy->title }}', {{ $application->vacancy->id }})" title="Выслать оффер">
                                            <span class="material-icons">mail</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="hr-empty-state">
            <div class="hr-empty-state-icon">
                <span class="material-icons">how_to_reg</span>
            </div>
            <p class="hr-empty-state-text">Нет приглашенных кандидатов</p>
        </div>
    @endif
</div>

<!-- Модальное окно для отправки оффера -->
<div id="offerModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeOfferModal()"></div>
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <span class="material-icons">mail</span>
                Отправить оффер
            </h3>
            <button type="button" class="modal-close" onclick="closeOfferModal()">
                <span class="material-icons">close</span>
            </button>
        </div>
        <form id="offerForm" method="POST" action="">
            @csrf
            <div class="modal-body">
                <div class="offer-candidate-info">
                    <div class="info-row">
                        <span class="info-label">Кандидат:</span>
                        <span class="info-value" id="offerCandidateName"></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Вакансия:</span>
                        <span class="info-value" id="offerVacancyTitle"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="salary_gross" class="form-label">
                        <span class="material-icons">attach_money</span>
                        Заработная плата (до вычета налогов)
                    </label>
                    <input type="number" 
                           id="salary_gross" 
                           name="salary_gross" 
                           class="form-control" 
                           placeholder="Например: 80000" 
                           min="0" 
                           step="1000"
                           required>
                    <small class="form-text">Укажите сумму в рублях</small>
                </div>
                
                <div class="form-group">
                    <label for="cover_letter" class="form-label">
                        <span class="material-icons">description</span>
                        Сопроводительный текст
                    </label>
                    <textarea id="cover_letter" 
                              name="cover_letter" 
                              class="form-control" 
                              rows="8" 
                              placeholder="Напишите персонализированное сообщение для кандидата..."
                              required></textarea>
                    <small class="form-text">Это сообщение будет отправлено вместе с оффером</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeOfferModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">send</span>
                    Отправить оффер
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Быстрые действия -->
<div class="hr-quick-actions-card mt-4">
    <div class="hr-quick-actions-header">
        <div class="hr-quick-actions-icon">
            <span class="material-icons">flash_on</span>
        </div>
        <h3 class="hr-quick-actions-title">Быстрые действия</h3>
    </div>
    <div class="hr-quick-actions-grid">
        <a href="{{ route('hr.vacancies.create') }}" class="hr-quick-action-btn primary">
            <span class="material-icons">add</span>
            Создать вакансию
        </a>
        <a href="{{ route('hr.vacancies') }}" class="hr-quick-action-btn">
            <span class="material-icons">work</span>
            Управление вакансиями
        </a>
        <a href="{{ route('hr.applications') }}" class="hr-quick-action-btn">
            <span class="material-icons">description</span>
            Просмотр заявок
        </a>
        <a href="{{ route('vacancies.public') }}" class="hr-quick-action-btn">
            <span class="material-icons">visibility</span>
            Публичный каталог
        </a>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('applicationsChart').getContext('2d');
    const chartData = @json($chartData);
    
    new Chart(ctx, {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});

// Модальное окно для отправки оффера
function showOfferModal(applicationId, candidateName, vacancyTitle, vacancyId) {
    const modal = document.getElementById('offerModal');
    const form = document.getElementById('offerForm');
    const candidateNameEl = document.getElementById('offerCandidateName');
    const vacancyTitleEl = document.getElementById('offerVacancyTitle');
    
    // Устанавливаем action формы
    form.action = `/hr/applications/${applicationId}/send-offer`;
    
    // Заполняем информацию
    candidateNameEl.textContent = candidateName;
    vacancyTitleEl.textContent = vacancyTitle;
    
    // Очищаем поля формы
    document.getElementById('salary_gross').value = '';
    document.getElementById('cover_letter').value = '';
    
    // Показываем модалку
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeOfferModal() {
    const modal = document.getElementById('offerModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Закрытие по Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('offerModal');
        if (modal && modal.style.display === 'flex') {
            closeOfferModal();
        }
    }
});
</script>

<style>
/* Стили для модального окна оффера */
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
    font-size: 20px;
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
}

.modal-close:hover {
    background: #f8f9fa;
}

.modal-body {
    padding: 24px;
}

.offer-candidate-info {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
}

.info-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.info-row:last-child {
    margin-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #6c757d;
    min-width: 100px;
}

.info-value {
    color: #2C3E50;
    font-weight: 500;
}

.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2C3E50;
    margin-bottom: 8px;
}

.form-label .material-icons {
    font-size: 20px;
    color: #D00E46;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #D00E46;
    box-shadow: 0 0 0 3px rgba(208, 14, 70, 0.1);
}

.form-text {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #6c757d;
}

textarea.form-control {
    resize: vertical;
    font-family: inherit;
    line-height: 1.6;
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
</style>
@endpush
@endsection