@extends('layouts.app')

@section('title', 'Отклики')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <div class="page-header-icon">
            <span class="material-icons">people</span>
        </div>
        <div class="page-header-text">
            <h1 class="page-header-title">Отклики</h1>
            <p class="page-header-subtitle">Управление откликами на ваши вакансии</p>
        </div>
        <div class="page-header-count">
            <span class="count-number">{{ $applications->total() }}</span>
            <span class="count-label">откликов</span>
        </div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('hr.dashboard') }}" class="btn btn-outline" style="color: white;">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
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
    <form method="GET" action="{{ route('hr.applications') }}" class="filters-form">
        <div class="filters-grid">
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
            
            <div class="filter-group">
                <label for="vacancy_id" class="filter-label">Вакансия</label>
                <select name="vacancy_id" id="vacancy_id" class="filter-select">
                    <option value="">Все вакансии</option>
                    @foreach($vacancies as $vacancy)
                        <option value="{{ $vacancy->id }}" {{ request('vacancy_id') == $vacancy->id ? 'selected' : '' }}>
                            {{ $vacancy->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label for="search" class="filter-label">Поиск</label>
                <input type="text" name="search" id="search" class="filter-input" 
                       value="{{ request('search') }}" placeholder="Имя или email соискателя">
            </div>
        </div>
        
        <div class="filters-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-icons">search</span>
                Поиск
            </button>
            <a href="{{ route('hr.applications') }}" class="btn btn-outline">
                <span class="material-icons">clear</span>
                Сбросить
            </a>
        </div>
    </form>
</div>

<!-- Список заявок -->
<div class="applications-main-card">
    @if($applications->count() > 0)
        <div class="applications-table-container">
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Соискатель</th>
                        <th>Вакансия</th>
                        <th>Статус</th>
                        <th>AI %</th>
                        <th>Время подачи</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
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
                                    <a href="{{ route('hr.vacancies.show', $application->vacancy) }}" 
                                       class="vacancy-title-link">
                                        {{ Str::limit($application->vacancy->title, 30) }}
                                    </a>
                                    <small class="vacancy-company">{{ $application->vacancy->company->name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ \App\Enums\ApplicationStatus::from($application->status)->badgeClass() }}">
                                    {{ \App\Enums\ApplicationStatus::from($application->status)->label() }}
                                </span>
                            </td>
                            <td>
                                @if(!is_null($application->ai_procent))
                                    <span class="badge" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color:#16a34a; border:1px solid #bbf7d0;">{{ $application->ai_procent }}%</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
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
                                <div class="action-buttons">
                                    <a href="{{ route('hr.applications.show', $application) }}" 
                                       class="btn-action btn-view" 
                                       title="Просмотр">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Пагинация -->
        <div class="applications-pagination">
            {{ $applications->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-icons">people_outline</span>
            </div>
            <h4 class="empty-state-title">Заявки не найдены</h4>
            <p class="empty-state-text">Попробуйте изменить параметры поиска или фильтры</p>
        </div>
    @endif
</div>

<!-- Модальное окно для изменения статуса -->
<div id="statusModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="statusModalTitle">Изменить статус заявки</h3>
            <button type="button" class="btn-close" onclick="closeStatusModal()">&times;</button>
        </div>
        <form id="statusForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите изменить статус заявки на <strong id="statusLabel"></strong>?</p>
                <div class="mb-3">
                    <label for="notes" class="form-label">Комментарий (необязательно):</label>
                    <textarea name="notes" id="notes" class="form-control" 
                              rows="3" placeholder="Добавьте комментарий к изменению статуса"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-primary">
                    Изменить статус
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showStatusModal(applicationId, status, statusLabel) {
    document.getElementById('statusLabel').textContent = statusLabel;
    document.getElementById('statusForm').action = `/hr/applications/${applicationId}/status`;
    document.getElementById('statusForm').innerHTML += `<input type="hidden" name="status" value="${status}">`;
    document.getElementById('statusModal').style.display = 'block';
}

function closeStatusModal() {
    document.getElementById('statusModal').style.display = 'none';
    document.getElementById('notes').value = '';
    // Удаляем скрытое поле статуса
    const hiddenInput = document.querySelector('input[name="status"]');
    if (hiddenInput) {
        hiddenInput.remove();
    }
}
</script>
@endsection
