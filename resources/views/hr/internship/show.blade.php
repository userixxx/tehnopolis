@extends('layouts.app')

@section('title', 'Детали заявки на стажировку - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
<div class="hr-header">
    <div class="hr-header-content">
        <div class="hr-header-info">
            <div class="hr-header-icon">
                <span class="material-icons">school</span>
            </div>
            <div>
                <h1 class="hr-title">Детали заявки на стажировку</h1>
                <p class="hr-subtitle">{{ $internship->university_name }} • {{ $internship->specialization->name }}</p>
            </div>
        </div>
        <div class="hr-actions">
            <a href="{{ route('hr.internships') }}" class="btn btn-outline">
                <span class="material-icons">arrow_back</span>
                Назад к списку
            </a>
        </div>
    </div>
</div>

<!-- Основной контент -->
<div class="hr-content-grid">
    <!-- Информация об учебном заведении -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">apartment</span>
                Информация об учебном заведении
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">business</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Название</div>
                        <div class="info-value">{{ $internship->university_name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">person</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Контактное лицо</div>
                        <div class="info-value">{{ $internship->contact_person }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">email</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Email</div>
                        <div class="info-value">
                            <a href="mailto:{{ $internship->email }}">{{ $internship->email }}</a>
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">phone</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Телефон</div>
                        <div class="info-value">
                            <a href="tel:{{ $internship->phone }}">{{ $internship->phone }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Информация о стажировке -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">info</span>
                Детали стажировки
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">category</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Специализация</div>
                        <div class="info-value">{{ $internship->specialization->name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">people</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Количество студентов</div>
                        <div class="info-value">{{ $internship->students_count }} человек</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">event</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Дата начала</div>
                        <div class="info-value">{{ $internship->start_date->format('d.m.Y') }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">event</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Дата окончания</div>
                        <div class="info-value">{{ $internship->end_date->format('d.m.Y') }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Продолжительность</div>
                        <div class="info-value">{{ $internship->getDurationInDays() }} дней</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">
                            @if($internship->status === 'pending') pending
                            @elseif($internship->status === 'approved') check_circle
                            @else cancel
                            @endif
                        </span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Статус</div>
                        <div class="info-value">
                            @if($internship->status === 'pending')
                                <span class="badge badge-warning">На рассмотрении</span>
                            @elseif($internship->status === 'approved')
                                <span class="badge badge-success">Одобрено</span>
                            @elseif($internship->status === 'rejected')
                                <span class="badge badge-error">Отклонено</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Данные студентов -->
@if($internship->students_data || $internship->excel_file_path)
<div class="hr-content-card mt-3">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">group</span>
            Список студентов
        </h3>
    </div>
    <div class="hr-content-card-body">
        @if($internship->students_data && is_array($internship->students_data) && count($internship->students_data) > 0)
            <div class="table-responsive">
                <table class="applications-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>ФИО</th>
                            <th>Группа/Курс</th>
                            <th>Email</th>
                            <th>Телефон</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($internship->students_data as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $student['name'] ?? '-' }}</td>
                                <td>{{ $student['group'] ?? '-' }}</td>
                                <td>{{ $student['email'] ?? '-' }}</td>
                                <td>{{ $student['phone'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($internship->excel_file_path)
            <div class="file-info">
                <div class="file-icon">
                    <span class="material-icons">description</span>
                </div>
                <div class="file-details">
                    <div class="file-name">{{ basename($internship->excel_file_path) }}</div>
                    <a href="{{ asset('storage/' . $internship->excel_file_path) }}" 
                       class="btn btn-sm btn-outline" download>
                        <span class="material-icons">download</span>
                        Скачать список
                    </a>
                </div>
            </div>
        @else
            <p class="text-muted">Данные о студентах не предоставлены</p>
        @endif
    </div>
</div>
@endif

<!-- Причина отклонения (если есть) -->
@if($internship->status === 'rejected' && $internship->rejection_reason)
<div class="hr-content-card mt-3">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">report</span>
            Причина отклонения
        </h3>
    </div>
    <div class="hr-content-card-body">
        <p>{{ $internship->rejection_reason }}</p>
        @if($internship->processed_at && $internship->processor)
            <div class="mt-2 text-muted" style="font-size: 13px;">
                Отклонено {{ $internship->processed_at->format('d.m.Y H:i') }} пользователем {{ $internship->processor->name }}
            </div>
        @endif
    </div>
</div>
@endif

<!-- Действия -->
@if($internship->status === 'pending')
<div class="hr-content-card mt-3">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">settings</span>
            Действия
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="action-buttons">
            <form method="POST" action="{{ route('hr.internships.approve', $internship) }}" 
                  onsubmit="return confirm('Вы уверены, что хотите одобрить эту заявку на стажировку?')" 
                  style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <span class="material-icons">check_circle</span>
                    Одобрить заявку
                </button>
            </form>
            
            <button type="button" class="btn btn-error" onclick="openRejectModal()">
                <span class="material-icons">cancel</span>
                Отклонить заявку
            </button>
        </div>
    </div>
</div>
@endif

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
        <form method="POST" action="{{ route('hr.internships.reject', $internship) }}">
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
function openRejectModal() {
    const modal = document.getElementById('rejectModal');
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

