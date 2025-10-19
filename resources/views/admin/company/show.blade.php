@extends('layouts.app')

@section('title', 'Детали компании')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Детали компании</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.companies') }}" class="btn btn-secondary">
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
                    <span class="material-icons">business</span>
                    {{ $company->name }}
                </h3>
                <span class="badge {{ \App\Enums\CompanyStatus::from($company->status)->badgeClass() }}">
                    {{ \App\Enums\CompanyStatus::from($company->status)->label() }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Основная информация</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Название:</strong></td>
                                <td>{{ $company->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Платформа:</strong></td>
                                <td>{{ $company->platform->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Статус:</strong></td>
                                <td>
                                    <span class="badge {{ \App\Enums\CompanyStatus::from($company->status)->badgeClass() }}">
                                        {{ \App\Enums\CompanyStatus::from($company->status)->label() }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Дата создания:</strong></td>
                                <td>{{ $company->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Дата обновления:</strong></td>
                                <td>{{ $company->updated_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Контактная информация</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $company->email ?? 'Не указан' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Телефон:</strong></td>
                                <td>{{ $company->phone ?? 'Не указан' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Адрес:</strong></td>
                                <td>{{ $company->address ?? 'Не указан' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Веб-сайт:</strong></td>
                                <td>
                                    @if($company->website)
                                        <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                                    @else
                                        Не указан
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($company->description)
                    <div class="mt-3">
                        <h5>Описание</h5>
                        <p>{{ $company->description }}</p>
                    </div>
                @endif
                
                @if($company->rejection_reason)
                    <div class="mt-3">
                        <h5>Причина отклонения</h5>
                        <div class="alert alert-error">
                            {{ $company->rejection_reason }}
                        </div>
                    </div>
                @endif
                
                @if($company->suspension_reason)
                    <div class="mt-3">
                        <h5>Причина блокировки</h5>
                        <div class="alert alert-warning">
                            {{ $company->suspension_reason }}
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
                @if($company->status === \App\Enums\CompanyStatus::PENDING->value)
                    <form action="{{ route('admin.companies.approve', $company) }}" method="POST" class="mb-2">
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
                @elseif($company->status === \App\Enums\CompanyStatus::APPROVED->value)
                    <button type="button" class="btn btn-warning w-100" 
                            onclick="showSuspendModal()">
                        <span class="material-icons">block</span>
                        Заблокировать
                    </button>
                @endif

                <!-- Impersonation -->
                @if($company->status === \App\Enums\CompanyStatus::APPROVED->value && $company->users()->where('role', 'hr')->exists())
                    <form action="{{ route('admin.companies.impersonate', $company) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-info w-100" 
                                onclick="return confirm('Войти от имени компании {{ $company->name }}?')">
                            <span class="material-icons">person_pin</span>
                            Войти от имени компании
                        </button>
                    </form>
                @endif

                <!-- Управление доступом к банку резюме -->
                <div class="divider"></div>
                <h5 class="mb-3">Доступ к банку резюме</h5>
                
                @if($company->resume_bank_access_status === 'none')
                    <div class="alert alert-info">
                        <span class="material-icons">info</span>
                        Доступ не запрашивался
                    </div>
                @elseif($company->resume_bank_access_status === 'requested')
                    <div class="alert alert-warning">
                        <span class="material-icons">schedule</span>
                        Запрос ожидает рассмотрения
                    </div>
                    <form action="{{ route('admin.companies.resume-bank-access.approve', $company) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" 
                                onclick="return confirm('Одобрить доступ к банку резюме?')">
                            <span class="material-icons">check</span>
                            Одобрить доступ
                        </button>
                    </form>
                    <button type="button" class="btn btn-error w-100" 
                            onclick="showRejectResumeBankModal()">
                        <span class="material-icons">close</span>
                        Отклонить доступ
                    </button>
                @elseif($company->resume_bank_access_status === 'approved')
                    <div class="alert alert-success">
                        <span class="material-icons">check_circle</span>
                        Доступ одобрен
                        @if($company->resume_bank_access_approved_at)
                            <br><small>{{ $company->resume_bank_access_approved_at->format('d.m.Y H:i') }}</small>
                        @endif
                    </div>
                @elseif($company->resume_bank_access_status === 'rejected')
                    <div class="alert alert-error">
                        <span class="material-icons">cancel</span>
                        Доступ отклонен
                        @if($company->resume_bank_access_rejection_reason)
                            <br><small>{{ $company->resume_bank_access_rejection_reason }}</small>
                        @endif
                    </div>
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
                    <span>Пользователи:</span>
                    <strong>{{ $company->users->count() }}</strong>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span>Вакансии:</span>
                    <strong>{{ $company->vacancies->count() }}</strong>
                </div>
                <div class="d-flex justify-between">
                    <span>Заявки:</span>
                    <strong>{{ $company->applications->count() }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить компанию</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form action="{{ route('admin.companies.reject', $company) }}" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить компанию <strong>{{ $company->name }}</strong>?</p>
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
        <form action="{{ route('admin.companies.suspend', $company) }}" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите заблокировать компанию <strong>{{ $company->name }}</strong>?</p>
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

<!-- Модальное окно для отклонения доступа к банку резюме -->
<div id="rejectResumeBankModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить доступ к банку резюме</h3>
            <button type="button" class="btn-close" onclick="closeRejectResumeBankModal()">&times;</button>
        </div>
        <form action="{{ route('admin.companies.resume-bank-access.reject', $company) }}" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить доступ к банку резюме для компании <strong>{{ $company->name }}</strong>?</p>
                <div class="mb-3">
                    <label for="resume_bank_rejection_reason" class="form-label">Причина отклонения:</label>
                    <textarea name="rejection_reason" id="resume_bank_rejection_reason" class="form-control" 
                              rows="3" required placeholder="Укажите причину отклонения доступа к банку резюме"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRejectResumeBankModal()">
                    Отмена
                </button>
                <button type="submit" class="btn btn-error">
                    Отклонить доступ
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

function showSuspendModal() {
    document.getElementById('suspendModal').style.display = 'block';
}

function closeSuspendModal() {
    document.getElementById('suspendModal').style.display = 'none';
    document.getElementById('suspension_reason').value = '';
}

function showRejectResumeBankModal() {
    document.getElementById('rejectResumeBankModal').style.display = 'block';
}

function closeRejectResumeBankModal() {
    document.getElementById('rejectResumeBankModal').style.display = 'none';
    document.getElementById('resume_bank_rejection_reason').value = '';
}
</script>
@endsection
