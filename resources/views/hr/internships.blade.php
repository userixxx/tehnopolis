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
            <span class="count-number">{{ $internshipApplications->total() }}</span>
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
    <div class="stat-card stat-card-warning">
        <div class="stat-icon">
            <span class="material-icons">pending</span>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $stats['pending'] }}</div>
            <div class="stat-label">На рассмотрении</div>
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
    <form method="GET" action="{{ route('hr.internships') }}" class="filters-form">
        <div class="filters-grid">
            <div class="filter-group">
                <label for="status" class="filter-label">Статус</label>
                <select name="status" id="status" class="filter-select">
                    <option value="">Все статусы</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>На рассмотрении</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Одобрено</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Отклонено</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="specialization" class="filter-label">Специализация</label>
                <select name="specialization" id="specialization" class="filter-select">
                    <option value="">Все специализации</option>
                    @foreach($specializations as $specialization)
                        <option value="{{ $specialization->id }}" {{ request('specialization') == $specialization->id ? 'selected' : '' }}>
                            {{ $specialization->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label for="search" class="filter-label">Поиск</label>
                <input type="text" name="search" id="search" class="filter-input" 
                       value="{{ request('search') }}" placeholder="Название вуза или контактное лицо">
            </div>
        </div>
        
        <div class="filters-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-icons">search</span>
                Поиск
            </button>
            <a href="{{ route('hr.internships') }}" class="btn btn-outline">
                <span class="material-icons">clear</span>
                Сбросить
            </a>
        </div>
    </form>
</div>

<!-- Список заявок -->
<div class="applications-main-card">
    @if($internshipApplications->count() > 0)
        <div class="applications-table-container">
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Учебное заведение</th>
                        <th>Контактное лицо</th>
                        <th>Специализация</th>
                        <th>Кол-во студентов</th>
                        <th>Период</th>
                        <th>Статус</th>
                        <th>Дата подачи</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($internshipApplications as $internship)
                        <tr>
                            <td>
                                <div class="applicant-info">
                                    <div class="applicant-icon">
                                        <span class="material-icons">apartment</span>
                                    </div>
                                    <div>
                                        <div class="applicant-name">{{ $internship->university_name }}</div>
                                        <div class="applicant-email">{{ $internship->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="applicant-name">{{ $internship->contact_person }}</div>
                                <div class="applicant-email">{{ $internship->phone }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $internship->specialization->name }}</span>
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $internship->students_count }} чел.</span>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    {{ $internship->start_date->format('d.m.Y') }} - <br>
                                    {{ $internship->end_date->format('d.m.Y') }}
                                </div>
                            </td>
                            <td>
                                @if($internship->status === 'pending')
                                    <span class="badge badge-warning">На рассмотрении</span>
                                @elseif($internship->status === 'approved')
                                    <span class="badge badge-success">Одобрено</span>
                                @elseif($internship->status === 'rejected')
                                    <span class="badge badge-error">Отклонено</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 13px; color: #929292;">
                                    {{ $internship->created_at->format('d.m.Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('hr.internships.show', $internship) }}" class="btn-icon btn-icon-primary" title="Просмотр">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    @if($internship->status === 'pending')
                                        <form method="POST" action="{{ route('hr.internships.approve', $internship) }}" style="display: inline;" 
                                              onsubmit="return confirm('Вы уверены, что хотите одобрить эту заявку?')">
                                            @csrf
                                            <button type="submit" class="btn-icon btn-icon-success" title="Одобрить">
                                                <span class="material-icons">check_circle</span>
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn-icon btn-icon-error" title="Отклонить"
                                                onclick="openRejectModal({{ $internship->id }})">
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
        @if($internshipApplications->hasPages())
            <div class="pagination-wrapper">
                {{ $internshipApplications->links() }}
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
function openRejectModal(internshipId) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    form.action = `/hr/internships/${internshipId}/reject`;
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

