@extends('layouts.app')

@section('title', 'Детали вакансии')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Детали вакансии</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.vacancies') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад к списку
        </a>
    </div>
</div>

<div class="row">
    <!-- Основная информация -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">work</span>
                    {{ $vacancy->title }}
                </h3>
                <span class="badge {{ \App\Enums\VacancyStatus::from($vacancy->status)->badgeClass() }}">
                    {{ \App\Enums\VacancyStatus::from($vacancy->status)->label() }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Основная информация</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Название:</strong></td>
                                <td>{{ $vacancy->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>Компания:</strong></td>
                                <td>{{ $vacancy->company->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Специализация:</strong></td>
                                <td>{{ $vacancy->specialization->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Статус:</strong></td>
                                <td>
                                    <span class="badge {{ \App\Enums\VacancyStatus::from($vacancy->status)->badgeClass() }}">
                                        {{ \App\Enums\VacancyStatus::from($vacancy->status)->label() }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Тип занятости:</strong></td>
                                <td>{{ \App\Enums\EmploymentType::safeLabel($vacancy->employment_type) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Опыт:</strong></td>
                                <td>{{ \App\Enums\ExperienceLevel::safeLabel($vacancy->experience_level) }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Условия работы</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Зарплата:</strong></td>
                                <td>
                                    @if($vacancy->salary_min && $vacancy->salary_max)
                                        {{ number_format($vacancy->salary_min) }} - {{ number_format($vacancy->salary_max) }} ₽
                                    @elseif($vacancy->salary_min)
                                        от {{ number_format($vacancy->salary_min) }} ₽
                                    @elseif($vacancy->salary_max)
                                        до {{ number_format($vacancy->salary_max) }} ₽
                                    @else
                                        По договоренности
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Локация:</strong></td>
                                <td>{{ $vacancy->location }}</td>
                            </tr>
                            <tr>
                                <td><strong>Удаленная работа:</strong></td>
                                <td>
                                    @if($vacancy->is_remote)
                                        <span class="badge badge-success">Да</span>
                                    @else
                                        <span class="badge badge-outline">Нет</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Дата создания:</strong></td>
                                <td>{{ $vacancy->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Дата обновления:</strong></td>
                                <td>{{ $vacancy->updated_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h5>Описание</h5>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($vacancy->description)) !!}
                    </div>
                </div>
                
                <div class="mt-3">
                    <h5>Требования</h5>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($vacancy->requirements)) !!}
                    </div>
                </div>
                
                <div class="mt-3">
                    <h5>Обязанности</h5>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($vacancy->responsibilities)) !!}
                    </div>
                </div>
                
                @if($vacancy->rejection_reason)
                    <div class="mt-3">
                        <h5>Причина отклонения</h5>
                        <div class="alert alert-error">
                            {{ $vacancy->rejection_reason }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Действия и статистика -->
    <div class="col-md-4">
        <!-- Действия -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">settings</span>
                    Действия
                </h3>
            </div>
            <div class="card-body">
                @if($vacancy->status === \App\Enums\VacancyStatus::PENDING->value)
                    <form action="{{ route('admin.vacancies.approve', $vacancy) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <span class="material-icons">check</span>
                            Одобрить
                        </button>
                    </form>
                    
                    <button type="button" class="btn btn-error w-100" 
                            onclick="showRejectModal()">
                        <span class="material-icons">close</span>
                        Отклонить
                    </button>
                @endif
            </div>
        </div>
        
        <!-- Статистика -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">analytics</span>
                    Статистика
                </h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-between mb-2">
                    <span>Заявки:</span>
                    <strong>{{ $vacancy->applications->count() }}</strong>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span>Медианный AI %:</span>
                    @php
                        $vals = $vacancy->applications->pluck('ai_procent')->filter(fn($v) => !is_null($v))->sort()->values();
                        $cnt = $vals->count();
                        $median = $cnt ? ($cnt % 2 ? $vals[intval($cnt/2)] : intval(round(($vals[$cnt/2 - 1] + $vals[$cnt/2]) / 2))) : null;
                    @endphp
                    <strong>{{ $median !== null ? ($median . '%') : '—' }}</strong>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span>Новые:</span>
                    <strong>{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::NEW->value)->count() }}</strong>
                </div>
                <div class="d-flex justify-between">
                    <span>Рассмотренные:</span>
                    <strong>{{ $vacancy->applications->where('status', \App\Enums\ApplicationStatus::REVIEWED->value)->count() }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить вакансию</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form action="{{ route('admin.vacancies.reject', $vacancy) }}" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить вакансию <strong>{{ $vacancy->title }}</strong>?</p>
                <div class="mb-3">
                    <label for="rejection_reason" class="form-label">Причина отклонения:</label>
                    <textarea name="rejection_reason" id="rejection_reason" class="form-control" 
                              rows="3" required placeholder="Укажите причину отклонения"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-error">
                    Отклонить
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal() {
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}
</script>
@endsection
