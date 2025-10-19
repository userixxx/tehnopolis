@extends('layouts.app')

@section('title', 'Детали заявки - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
<div class="hr-header">
    <div class="hr-header-content">
        <div class="hr-header-info">
            <div class="hr-header-icon">
                <span class="material-icons">description</span>
            </div>
            <div>
                <h1 class="hr-title">Детали заявки</h1>
                <p class="hr-subtitle">{{ $application->full_name }} • {{ $application->vacancy->title }}</p>
            </div>
        </div>
        <div class="hr-actions">
            <a href="{{ route('hr.applications') }}" class="btn btn-outline">
                <span class="material-icons">arrow_back</span>
                Назад к списку
            </a>
        </div>
    </div>
</div>

<!-- Основной контент -->
<div class="hr-content-grid">
    <!-- Информация о кандидате -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                Информация о кандидате
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="candidate-info m-2">
                <div class="candidate-avatar">
                    <span class="material-icons">person</span>
                </div>
                <div class="candidate-details">
                    <h4 class="candidate-name">{{ $application->full_name }}</h4>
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
                        <div class="meta-item">
                            <span class="material-icons">schedule</span>
                            <span>Подана {{ $application->created_at->diffForHumans() }}</span>
                        </div>
                        @if(!is_null($application->ai_procent))
                        <div class="meta-item">
                            <span class="material-icons">smart_toy</span>
                            <span>AI соответствие: <strong>{{ $application->ai_procent }}%</strong></span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Информация о вакансии -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                Информация о вакансии
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="vacancy-info m-2">
                <h4 class="vacancy-title">
                    <a href="{{ route('hr.vacancies.show', $application->vacancy) }}" class="vacancy-link">
                        {{ $application->vacancy->title }}
                    </a>
                </h4>
                <div class="vacancy-meta">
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
                        <span>{{ $application->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Резюме -->
@if($application->resume_path)
<div class="hr-content-card">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            Резюме
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="resume-info">
            <div class="resume-icon">
                <span class="material-icons">picture_as_pdf</span>
            </div>
            <div class="resume-details">
                <div class="resume-name">{{ basename($application->resume_path) }}</div>
                <div class="resume-actions">
                    <a href="{{ route('hr.applications.resume', $application) }}" 
                       target="_blank" class="btn btn-outline">
                        <span class="material-icons">download</span>
                        Скачать
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Комментарии HR -->
@if($application->notes)
<div class="hr-content-card mt-4">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">comment</span>
            Комментарии HR
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="notes-content">
            {!! nl2br(e($application->notes)) !!}
        </div>
    </div>
</div>
@endif

<!-- Информация об оффере -->
@if($application->status === 'accepted' && $application->jobOffer && $application->jobOffer->isSent())
<div class="hr-content-card">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">mail</span>
            Информация об оффере
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="offer-info">
            <div class="offer-details">
                <div class="offer-item">
                    <span class="offer-label">Заработная плата:</span>
                    <span class="offer-value">{{ number_format($application->jobOffer->salary_gross, 0, ',', ' ') }} ₽</span>
                </div>
                <div class="offer-item">
                    <span class="offer-label">Отправлен:</span>
                    <span class="offer-value">{{ $application->jobOffer->sent_at->format('d.m.Y H:i') }}</span>
                </div>
                <div class="offer-item">
                    <span class="offer-label">Статус:</span>
                    <span class="badge {{ $application->jobOffer->status->badgeClass() }}">{{ $application->jobOffer->status->label() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Действия -->
<div class="hr-content-card mt-4">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            Действия
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="actions-grid">
            @if($application->status === 'new' || $application->status === 'reviewed')
                <!-- Быстрые действия -->
                <div class="action-group">
                    <div class="action-buttons">
                        <form action="{{ route('hr.applications.status', $application) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" class="btn btn-success">
                                <span class="material-icons">check</span>
                                Пригласить
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-error" onclick="showRejectModal()">
                            <span class="material-icons">close</span>
                            Отклонить
                        </button>
                        
                        <form action="{{ route('hr.applications.status', $application) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="archived">
                            <button type="submit" class="btn btn-secondary">
                                <span class="material-icons">archive</span>
                                В архив
                            </button>
                        </form>
                    </div>
                </div>
            @endif
            
            @if($application->status === 'accepted' && $application->jobOffer && $application->jobOffer->isSent() && $application->jobOffer->status->value === 'sent')
                <!-- Действия с оффером -->
                <div class="action-group">
                    <h4 class="action-group-title">Оффер</h4>
                    <div class="action-buttons">
                        <form action="{{ route('hr.applications.reject-offer', $application) }}" method="POST" 
                              onsubmit="return confirm('Вы уверены, что кандидат отказался от оффера?')">
                            @csrf
                            <button type="submit" class="btn btn-warning">
                                <span class="material-icons">thumb_down</span>
                                Отказался от оффера
                            </button>
                        </form>
                    </div>
                </div>
            @endif
            
            <!-- Контактные действия -->
            <div class="action-group">
                <h4 class="action-group-title">Связь с кандидатом</h4>
                <div class="action-buttons">
                    <a href="mailto:{{ $application->email }}" class="btn btn-outline">
                        <span class="material-icons">email</span>
                        Написать email
                    </a>
                    
                    @if($application->phone)
                        <a href="tel:{{ $application->phone }}" class="btn btn-outline">
                            <span class="material-icons">phone</span>
                            Позвонить
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeRejectModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <span class="material-icons">close</span>
                Отклонить заявку
            </h3>
            <button type="button" class="modal-close" onclick="closeRejectModal()">
                <span class="material-icons">close</span>
            </button>
        </div>
        <form action="{{ route('hr.applications.status', $application) }}" method="POST">
            @csrf
            <input type="hidden" name="status" value="rejected">
            <div class="modal-body">
                <div class="form-group">
                    <label for="reject_notes" class="form-label">
                        <span class="material-icons">comment</span>
                        Причина отклонения
                    </label>
                    <textarea id="reject_notes" 
                              name="notes" 
                              class="form-control" 
                              rows="4" 
                              placeholder="Укажите причину отклонения заявки..."></textarea>
                    <small class="form-text">Если поле оставить пустым, будет отправлено стандартное сообщение</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeRejectModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-error">
                    <span class="material-icons">close</span>
                    Отклонить заявку
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Модальное окно для отклонения
function showRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Закрытие по Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('rejectModal');
        if (modal && modal.style.display === 'flex') {
            closeRejectModal();
        }
    }
});
</script>

<style>
/* Стили для страницы детальной карточки заявки */
.hr-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.hr-header-info {
    display: flex;
    align-items: center;
    gap: 16px;
}

.hr-header-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 4px 12px rgba(208, 14, 70, 0.3);
}

.hr-subtitle {
    color: #6c757d;
    margin: 4px 0 0 0;
    font-size: 14px;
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

/* Информация о кандидате */
.candidate-info {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

.candidate-avatar {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 16px;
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
    font-size: 24px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 16px 0;
}

.candidate-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15px;
    color: #6c757d;
}

.meta-item .material-icons {
    font-size: 20px;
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
    padding: 8px 0;
}

.vacancy-title {
    font-size: 20px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 20px 0;
}

.vacancy-link {
    color: #D00E46;
    text-decoration: none;
    transition: color 0.2s ease;
}

.vacancy-link:hover {
    color: #8B0000;
    text-decoration: underline;
}

.vacancy-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Резюме */
.resume-info {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border: 2px solid #e9ecef;
}

.resume-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.resume-details {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.resume-name {
    font-weight: 500;
    color: #2C3E50;
    font-size: 16px;
}

.resume-actions {
    display: flex;
    gap: 12px;
}

/* Комментарии */
.notes-content {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    padding: 24px;
    border-left: 4px solid #D00E46;
    line-height: 1.6;
    color: #2C3E50;
    font-size: 15px;
}

/* Информация об оффере */
.offer-info {
    padding: 8px 0;
}

.offer-details {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.offer-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.offer-label {
    font-weight: 500;
    color: #6c757d;
    font-size: 15px;
}

.offer-value {
    font-weight: 600;
    color: #2C3E50;
    font-size: 15px;
}

/* Действия */
.actions-grid {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.action-group {
    padding: 24px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.action-group-title {
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 20px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.action-group-title::before {
    content: '';
    width: 4px;
    height: 24px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 2px;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.action-buttons form {
    margin: 0;
}

.action-buttons .btn {
    min-width: 160px;
    justify-content: center;
    padding: 12px 20px;
    font-size: 15px;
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
    max-width: 500px;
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
    color: #dc3545;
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

.form-group {
    margin-bottom: 20px;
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
    font-size: 18px;
    color: #D00E46;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    font-family: inherit;
    line-height: 1.5;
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
    .hr-header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .hr-actions {
        width: 100%;
    }
    
    .hr-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .candidate-info {
        flex-direction: column;
        text-align: center;
    }
    
    .resume-details {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
    }
}
</style>
@endpush
@endsection