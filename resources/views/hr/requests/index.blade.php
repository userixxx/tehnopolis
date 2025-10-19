@extends('layouts.app')

@section('title', 'Заявки на стажировку')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <div class="page-header-icon">
            <span class="material-icons">school</span>
        </div>
        <div class="page-header-text">
            <h1 class="page-header-title">Заявки на стажировку</h1>
            <p class="page-header-subtitle">Заявки от учебных заведений на прохождение стажировки студентами</p>
        </div>
        <div class="page-header-count">
            <span class="count-number">{{ $requests->total() }}</span>
            <span class="count-label">заявок</span>
        </div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('hr.dashboard') }}" class="btn btn-outline" style="color: white;">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
        </a>
    </div>
</div>

<!-- Статистика -->
<div class="stats-row mb-4">
    <div class="stat-card stat-card-primary">
        <div class="stat-icon">
            <span class="material-icons">assignment</span>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Всего заявок</div>
        </div>
    </div>
    <div class="stat-card stat-card-success">
        <div class="stat-icon">
            <span class="material-icons">check_circle</span>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $stats['approved'] }}</div>
            <div class="stat-label">Одобрено</div>
        </div>
    </div>
    <div class="stat-card stat-card-error">
        <div class="stat-icon">
            <span class="material-icons">cancel</span>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $stats['rejected'] }}</div>
            <div class="stat-label">Отклонено</div>
        </div>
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
    <form method="GET" action="{{ route('hr.requests') }}" class="filters-form">
        <div class="filters-grid">
            <div class="filter-group">
                <label for="status" class="filter-label">Статус</label>
                <select name="status" id="status" class="filter-select">
                    <option value="">Все статусы</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Одобрено</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Отклонено</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="university_id" class="filter-label">Университет</label>
                <select name="university_id" id="university_id" class="filter-select">
                    <option value="">Все университеты</option>
                    @foreach($universities as $university)
                        <option value="{{ $university->id }}" {{ request('university_id') == $university->id ? 'selected' : '' }}>
                            {{ $university->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="filters-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-icons">search</span>
                Применить
            </button>
            <a href="{{ route('hr.requests') }}" class="btn btn-outline">
                <span class="material-icons">clear</span>
                Сбросить
            </a>
        </div>
    </form>
</div>

<!-- Список заявок -->
<div class="applications-main-card">
    @if($requests->count() > 0)
        <div class="applications-table-container">
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Учебное заведение</th>
                        <th>Контактное лицо</th>
                        <th>Направлений</th>
                        <th>Студентов (план)</th>
                        <th>Студентов (факт)</th>
                        <th>Конверсия</th>
                        <th>Статус</th>
                        <th>Дата подачи</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                        <tr>
                            <td>
                                <div class="applicant-info">
                                    <div class="applicant-icon">
                                        <span class="material-icons">apartment</span>
                                    </div>
                                    <div>
                                        <div class="applicant-name">{{ $req->university_name }}</div>
                                        <div class="applicant-email">{{ $req->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="applicant-name">{{ $req->contact_person }}</div>
                                <div class="applicant-email">{{ $req->phone }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $req->items->count() }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-secondary">{{ $req->total_planned_students }} чел.</span>
                            </td>
                            <td class="text-center">
                                @if($req->total_actual_students > 0)
                                    <span class="badge badge-success">{{ $req->total_actual_students }} чел.</span>
                                @else
                                    <span style="color: #929292;">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($req->total_actual_students > 0)
                                    <span class="badge" style="background-color: {{ $req->conversion_rate >= 80 ? '#10b981' : ($req->conversion_rate >= 50 ? '#f59e0b' : '#ef4444') }}; color: white;">
                                        {{ $req->conversion_rate }}%
                                    </span>
                                @else
                                    <span style="color: #929292;">—</span>
                                @endif
                            </td>
                            <td>
                                @if($req->status === 'approved')
                                <span class="badge badge-success">Одобрено</span>
                                @elseif($req->status === 'rejected')
                                    <span class="badge badge-error">Отклонено</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 13px; color: #929292;">
                                    {{ $req->created_at->format('d.m.Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('hr.requests.show', $req) }}" class="btn-icon btn-icon-primary" title="Просмотр">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    @if($req->status === 'approved')
                                        <button type="button" class="btn-icon btn-icon-error" title="Отклонить"
                                                onclick="openRejectModal({{ $req->id }})">
                                            <span class="material-icons">cancel</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($requests->hasPages())
            <div class="pagination-wrapper">
                {{ $requests->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-icons">school</span>
            </div>
            <h3 class="empty-state-title">Заявок на стажировку нет</h3>
            <p class="empty-state-description">
                Пока нет ни одной заявки на стажировку от учебных заведений.
            </p>
        </div>
    @endif
</div>

<!-- Модальное окно для отклонения заявки -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeRejectModal()"></div>
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Отклонить заявку на стажировку</h3>
            <button type="button" class="modal-close" onclick="closeRejectModal()">
                <span class="material-icons">close</span>
            </button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="rejection_reason" class="form-label">Причина отклонения <span style="color: #D00E46;">*</span></label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="5" class="form-control" 
                              placeholder="Укажите причину отклонения заявки" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeRejectModal()">Отмена</button>
                <button type="submit" class="btn btn-error">
                    <span class="material-icons">cancel</span>
                    Отклонить заявку
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openRejectModal(requestId) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    form.action = \`/hr/requests/\${requestId}/reject\`;
    modal.style.display = 'flex';
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}

// Закрытие по ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRejectModal();
    }
});
</script>
@endpush
@endsection
