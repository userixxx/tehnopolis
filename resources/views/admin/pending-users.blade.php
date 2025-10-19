@extends('layouts.app')

@section('title', 'Одобрение пользователей')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Одобрение пользователей</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад в панель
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
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pending-users') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Поиск:</label>
                <input type="text" name="search" id="search" class="form-control" 
                       value="{{ request('search') }}" placeholder="Имя, email или полное имя">
            </div>
            
            <div class="col-md-3">
                <label for="role" class="form-label">Роль:</label>
                <select name="role" id="role" class="form-control">
                    <option value="">Все роли</option>
                    <option value="hr" {{ request('role') == 'hr' ? 'selected' : '' }}>HR</option>
                    <option value="university" {{ request('role') == 'university' ? 'selected' : '' }}>ВУЗ</option>
                </select>
            </div>
            
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <span class="material-icons">search</span>
                    Поиск
                </button>
                
                <a href="{{ route('admin.pending-users') }}" class="btn btn-outline">
                    <span class="material-icons">clear</span>
                    Сбросить
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Список пользователей -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">person_add</span>
            Пользователи на одобрении ({{ $users->total() }})
        </h3>
    </div>
    
    @if($users->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Роль</th>
                        <th>Компания</th>
                        <th>Контакты</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $user->full_name }}</strong>
                                    <small class="text-muted">{{ $user->name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $user->role === 'hr' ? 'primary' : 'secondary' }}">
                                    {{ $user->role === 'hr' ? 'HR' : 'ВУЗ' }}
                                </span>
                            </td>
                            <td>
                                @if($user->company)
                                    <div class="d-flex flex-column">
                                        <strong>{{ $user->company->name }}</strong>
                                        <small class="text-muted">{{ $user->company->platform->name }}</small>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <a href="mailto:{{ $user->email }}" style="color: var(--red);">
                                        {{ $user->email }}
                                    </a>
                                    @if($user->phone)
                                        <a href="tel:{{ $user->phone }}" style="color: var(--red);">
                                            {{ $user->phone }}
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">{{ $user->created_at->format('d.m.Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-success" 
                                            onclick="approveUser({{ $user->id }})">
                                        <span class="material-icons">check</span>
                                        Одобрить
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-error" 
                                            onclick="showRejectModal({{ $user->id }}, '{{ $user->full_name }}')">
                                        <span class="material-icons">close</span>
                                        Отклонить
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Пагинация -->
        <div class="card-footer">
            {{ $users->links() }}
        </div>
    @else
        <div class="card-body text-center py-5">
            <span class="material-icons text-muted" style="font-size: 4rem;">person_check</span>
            <h3 class="text-muted mt-3">Нет пользователей на одобрении</h3>
            <p class="text-muted">Все заявки на регистрацию обработаны.</p>
        </div>
    @endif
</div>

<!-- Модальное окно для отклонения -->
<div id="rejectModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3 id="rejectModalTitle">Отклонить пользователя</h3>
            <button type="button" class="btn-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить пользователя <strong id="rejectUserName"></strong>?</p>
                <div class="mb-3">
                    <label for="rejection_reason" class="form-label">Причина отклонения *</label>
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
function approveUser(userId) {
    if (confirm('Вы уверены, что хотите одобрить этого пользователя?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/users/${userId}/approve`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}

function showRejectModal(userId, userName) {
    document.getElementById('rejectUserName').textContent = userName;
    document.getElementById('rejectForm').action = `/admin/users/${userId}/reject`;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}

// Закрытие модального окна по клику вне его
window.onclick = function(event) {
    const modal = document.getElementById('rejectModal');
    if (event.target === modal) {
        closeRejectModal();
    }
}
</script>
@endsection
