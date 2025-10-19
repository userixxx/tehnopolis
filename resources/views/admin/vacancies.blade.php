@extends('layouts.app')

@section('title', 'Управление вакансиями')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Управление вакансиями</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
        </a>
    </div>
</div>

<!-- Фильтры -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">filter_list</span>
            Фильтры
        </h3>
    </div>
    <form method="GET" action="{{ route('admin.vacancies') }}" class="d-flex gap-2 align-end">
        <div>
            <label for="status" class="form-label">Статус:</label>
            <select name="status" id="status" class="form-control">
                <option value="">Все статусы</option>
                @foreach(\App\Enums\VacancyStatus::options() as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label for="specialization_id" class="form-label">Специализация:</label>
            <select name="specialization_id" id="specialization_id" class="form-control">
                <option value="">Все специализации</option>
                @foreach($specializations as $specialization)
                    <option value="{{ $specialization->id }}" {{ request('specialization_id') == $specialization->id ? 'selected' : '' }}>
                        {{ $specialization->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label for="search" class="form-label">Поиск:</label>
            <input type="text" name="search" id="search" class="form-control" 
                   value="{{ request('search') }}" placeholder="Название или описание">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <span class="material-icons">search</span>
            Поиск
        </button>
        
        <a href="{{ route('admin.vacancies') }}" class="btn btn-outline">
            <span class="material-icons">clear</span>
            Сбросить
        </a>
    </form>
</div>

<!-- Список вакансий -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">work</span>
            Вакансии ({{ $vacancies->total() }})
        </h3>
    </div>
    
    @if($vacancies->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Компания</th>
                        <th>Специализация</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vacancies as $vacancy)
                        <tr>
                            <td>
                                <a href="{{ route('admin.vacancies.show', $vacancy) }}" 
                                   style="color: var(--red); text-decoration: none;">
                                    {{ Str::limit($vacancy->title, 50) }}
                                </a>
                            </td>
                            <td>{{ $vacancy->company->name }}</td>
                            <td>{{ $vacancy->specialization->name }}</td>
                            <td>
                                <span class="badge {{ \App\Enums\VacancyStatus::from($vacancy->status)->badgeClass() }}">
                                    {{ \App\Enums\VacancyStatus::from($vacancy->status)->label() }}
                                </span>
                            </td>
                            <td>{{ $vacancy->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.vacancies.show', $vacancy) }}" 
                                       class="btn btn-sm btn-outline">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    @if($vacancy->status === \App\Enums\VacancyStatus::PENDING->value)
                                        <form action="{{ route('admin.vacancies.approve', $vacancy) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <span class="material-icons">check</span>
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn btn-sm btn-error" 
                                                onclick="showRejectModal({{ $vacancy->id }}, '{{ $vacancy->title }}')">
                                            <span class="material-icons">close</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Пагинация -->
        <div class="card-footer">
            {{ $vacancies->links() }}
        </div>
    @else
        <div class="text-center p-4">
            <span class="material-icons" style="font-size: 48px; color: var(--textGray);">
                work_off
            </span>
            <p style="color: var(--textGray); margin-top: 16px;">
                Вакансии не найдены
            </p>
        </div>
    @endif
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить вакансию</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить вакансию <strong id="vacancyTitle"></strong>?</p>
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
function showRejectModal(vacancyId, vacancyTitle) {
    document.getElementById('vacancyTitle').textContent = vacancyTitle;
    document.getElementById('rejectForm').action = `/admin/vacancies/${vacancyId}/reject`;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}
</script>
@endsection
