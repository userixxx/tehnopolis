@extends('layouts.app')

@section('title', 'Запросы доступа к банку резюме')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="d-flex justify-between align-center mb-6">
        <div>
            <h1 class="text-headline mb-2">Запросы доступа к банку резюме</h1>
            <p class="text-muted">Управление запросами компаний на доступ к общему банку резюме</p>
        </div>
        <a href="{{ route('admin.companies') }}" class="btn btn-outline">
            <span class="material-icons">arrow_back</span>
            К управлению компаниями
        </a>
    </div>

    <!-- Фильтры -->
    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex align-center gap-4">
                <span class="text-muted">Фильтр по статусу:</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.resume-bank-access-requests', ['status' => 'all']) }}" 
                       class="btn btn-sm {{ request('status', 'pending') === 'all' ? 'btn-primary' : 'btn-outline' }}">
                        Все ({{ $stats['all'] }})
                    </a>
                    <a href="{{ route('admin.resume-bank-access-requests', ['status' => 'pending']) }}" 
                       class="btn btn-sm {{ request('status', 'pending') === 'pending' ? 'btn-primary' : 'btn-outline' }}">
                        Ожидают ({{ $stats['pending'] }})
                    </a>
                    <a href="{{ route('admin.resume-bank-access-requests', ['status' => 'approved']) }}" 
                       class="btn btn-sm {{ request('status') === 'approved' ? 'btn-primary' : 'btn-outline' }}">
                        Одобрены ({{ $stats['approved'] }})
                    </a>
                    <a href="{{ route('admin.resume-bank-access-requests', ['status' => 'rejected']) }}" 
                       class="btn btn-sm {{ request('status') === 'rejected' ? 'btn-primary' : 'btn-outline' }}">
                        Отклонены ({{ $stats['rejected'] }})
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($requests->count() > 0)
        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Компания</th>
                            <th>ИНН</th>
                            <th>Площадка</th>
                            <th>Запросил</th>
                            <th>Дата запроса</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td>
                                    <div class="d-flex align-center">
                                        <div class="company-avatar">
                                            @if($request->company->logo_path)
                                                <img src="{{ asset('storage/' . $request->company->logo_path) }}" alt="{{ $request->company->name }}">
                                            @else
                                                <span class="material-icons">business</span>
                                            @endif
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-weight-bold">{{ $request->company->name }}</div>
                                            <div class="text-muted text-sm">{{ $request->company->contact_person }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $request->company->inn }}</td>
                                <td>{{ $request->company->platform->name }}</td>
                                <td>{{ $request->requestedBy->name }}</td>
                                <td>{{ $request->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    @if($request->isPending())
                                        <span class="badge badge-warning">Ожидает рассмотрения</span>
                                    @elseif($request->isApproved())
                                        <span class="badge badge-success">Одобрен</span>
                                    @elseif($request->isRejected())
                                        <span class="badge badge-error">Отклонен</span>
                                    @endif
                                </td>
                                <td>
                                    @if($request->isPending())
                                        <div class="d-flex gap-2">
                                            <form action="{{ route('admin.companies.resume-bank-access.approve', $request->company) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Одобрить доступ к банку резюме для компании {{ $request->company->name }}?')">
                                                    <span class="material-icons">check</span>
                                                    Одобрить
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-error" 
                                                    onclick="showRejectModal({{ $request->company->id }}, '{{ $request->company->name }}')">
                                                <span class="material-icons">close</span>
                                                Отклонить
                                            </button>
                                        </div>
                                    @else
                                        <div class="text-muted text-sm">
                                            @if($request->processedBy)
                                                Обработал: {{ $request->processedBy->name }}<br>
                                                {{ $request->processed_at->format('d.m.Y H:i') }}
                                            @endif
                                            @if($request->isRejected() && $request->rejection_reason)
                                                <br><strong>Причина:</strong> {{ $request->rejection_reason }}
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-center mt-6">
            {{ $requests->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-icons">inbox</span>
            </div>
            <h3 class="empty-state-title">Нет запросов</h3>
            <p class="empty-state-text">В данный момент нет запросов на доступ к банку резюме</p>
        </div>
    @endif
</div>

<!-- Modal для отклонения запроса -->
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Отклонить запрос на доступ к банку резюме</h3>
            <button type="button" class="modal-close" onclick="closeRejectModal()">
                <span class="material-icons">close</span>
            </button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить запрос на доступ к банку резюме для компании <strong id="companyName"></strong>?</p>
                <div class="form-group">
                    <label for="rejection_reason">Причина отклонения:</label>
                    <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeRejectModal()">Отмена</button>
                <button type="submit" class="btn btn-error">Отклонить</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(companyId, companyName) {
    document.getElementById('companyName').textContent = companyName;
    document.getElementById('rejectForm').action = `/admin/companies/${companyId}/resume-bank-access/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejection_reason').value = '';
}

// Закрытие модального окна при клике вне его
window.onclick = function(event) {
    const modal = document.getElementById('rejectModal');
    if (event.target === modal) {
        closeRejectModal();
    }
}
</script>
@endsection