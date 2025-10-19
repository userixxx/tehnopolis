@extends('layouts.app')

@section('title', 'Управление компаниями')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Управление компаниями</h1>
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
    <form method="GET" action="{{ route('admin.companies') }}" class="d-flex gap-2 align-end">
        <div>
            <label for="status" class="form-label">Статус:</label>
            <select name="status" id="status" class="form-control">
                <option value="">Все статусы</option>
                @foreach(\App\Enums\CompanyStatus::options() as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label for="platform_id" class="form-label">Платформа:</label>
            <select name="platform_id" id="platform_id" class="form-control">
                <option value="">Все платформы</option>
                @foreach($platforms as $platform)
                    <option value="{{ $platform->id }}" {{ request('platform_id') == $platform->id ? 'selected' : '' }}>
                        {{ $platform->name }}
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
        
        <a href="{{ route('admin.companies') }}" class="btn btn-outline">
            <span class="material-icons">clear</span>
            Сбросить
        </a>
    </form>
</div>

<!-- Список компаний -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">business</span>
            Компании ({{ $companies->total() }})
        </h3>
    </div>
    
    @if($companies->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Платформа</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                        <tr>
                            <td>
                                <a href="{{ route('admin.companies.show', $company) }}" 
                                   style="color: var(--red); text-decoration: none;">
                                    {{ $company->name }}
                                </a>
                            </td>
                            <td>{{ $company->platform->name }}</td>
                            <td>
                                <span class="badge {{ \App\Enums\CompanyStatus::from($company->status)->badgeClass() }}">
                                    {{ \App\Enums\CompanyStatus::from($company->status)->label() }}
                                </span>
                            </td>
                            <td>{{ $company->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.companies.show', $company) }}" 
                                       class="btn btn-sm btn-outline">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    @if($company->status === \App\Enums\CompanyStatus::PENDING->value)
                                        <form action="{{ route('admin.companies.approve', $company) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <span class="material-icons">check</span>
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn btn-sm btn-error" 
                                                onclick="showRejectModal({{ $company->id }}, '{{ $company->name }}')">
                                            <span class="material-icons">close</span>
                                        </button>
                                    @endif
                                    
                                    @if($company->status === \App\Enums\CompanyStatus::APPROVED->value)
                                        <button type="button" class="btn btn-sm btn-warning" 
                                                onclick="showSuspendModal({{ $company->id }}, '{{ $company->name }}')">
                                            <span class="material-icons">block</span>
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
            {{ $companies->links() }}
        </div>
    @else
        <div class="text-center p-4">
            <span class="material-icons" style="font-size: 48px; color: var(--textGray);">
                business_off
            </span>
            <p style="color: var(--textGray); margin-top: 16px;">
                Компании не найдены
            </p>
        </div>
    @endif
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить компанию</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить компанию <strong id="companyTitle"></strong>?</p>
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

<!-- Модальное окно для блокировки -->
<div id="suspendModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Заблокировать компанию</h3>
            <button type="button" class="btn-close" onclick="closeSuspendModal()">&times;</button>
        </div>
        <form id="suspendForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите заблокировать компанию <strong id="suspendCompanyTitle"></strong>?</p>
                <div class="mb-3">
                    <label for="suspension_reason" class="form-label">Причина блокировки:</label>
                    <textarea name="suspension_reason" id="suspension_reason" class="form-control" 
                              rows="3" required placeholder="Укажите причину блокировки"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSuspendModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-warning">
                    Заблокировать
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(companyId, companyName) {
    document.getElementById('companyTitle').textContent = companyName;
    document.getElementById('rejectForm').action = `/admin/companies/${companyId}/reject`;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}

function showSuspendModal(companyId, companyName) {
    document.getElementById('suspendCompanyTitle').textContent = companyName;
    document.getElementById('suspendForm').action = `/admin/companies/${companyId}/suspend`;
    document.getElementById('suspendModal').style.display = 'block';
}

function closeSuspendModal() {
    document.getElementById('suspendModal').style.display = 'none';
    document.getElementById('suspension_reason').value = '';
}
</script>
@endsection
