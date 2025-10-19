@extends('layouts.app')

@section('title', 'Заявки на стажировку')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Заявки на стажировку</h1>
        <a href="{{ route('university.requests.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Создать заявку
        </a>
    </div>

    <!-- Статистика -->
    <div class="stats-grid" style="margin-bottom: 30px;">
        <div class="stat-card">
            <span class="material-icons">folder_open</span>
            <div class="stat-info">
                <h3>{{ $stats['total'] }}</h3>
                <p>Всего заявок</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons">schedule</span>
            <div class="stat-info">
                <h3>{{ $stats['pending'] }}</h3>
                <p>На рассмотрении</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons">check_circle</span>
            <div class="stat-info">
                <h3>{{ $stats['approved'] }}</h3>
                <p>Одобрено</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons">cancel</span>
            <div class="stat-info">
                <h3>{{ $stats['rejected'] }}</h3>
                <p>Отклонено</p>
            </div>
        </div>
    </div>

    <!-- Фильтры -->
    <div class="filters-card">
        <form method="GET" action="{{ route('university.requests') }}" class="filters-form">
            <div class="filter-group">
                <label for="status">Статус</label>
                <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                    <option value="">Все статусы</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>На рассмотрении</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Одобрено</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Отклонено</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="company_id">Компания</label>
                <select name="company_id" id="company_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Все компании</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if(request()->hasAny(['status', 'company_id']))
                <a href="{{ route('university.requests') }}" class="btn btn-outline">Сбросить</a>
            @endif
        </form>
    </div>

    <!-- Список заявок -->
    <div class="content-card">
        @if($requests->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Компания</th>
                            <th>Направлений</th>
                            <th>Студентов (план)</th>
                            <th>Студентов (факт)</th>
                            <th>Конверсия</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                            <tr>
                                <td>#{{ $req->id }}</td>
                                <td>
                                    <strong>{{ $req->company->name }}</strong>
                                </td>
                                <td class="text-center">{{ $req->items->count() }}</td>
                                <td class="text-center">{{ $req->total_planned_students }}</td>
                                <td class="text-center">
                                    @if($req->total_actual_students > 0)
                                        {{ $req->total_actual_students }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($req->total_actual_students > 0)
                                        <span class="badge badge-conversion" 
                                              style="background-color: {{ $req->conversion_rate >= 80 ? '#10b981' : ($req->conversion_rate >= 50 ? '#f59e0b' : '#ef4444') }}">
                                            {{ $req->conversion_rate }}%
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($req->status === 'pending')
                                        <span class="badge badge-warning">На рассмотрении</span>
                                    @elseif($req->status === 'approved')
                                        <span class="badge badge-success">Одобрено</span>
                                    @elseif($req->status === 'rejected')
                                        <span class="badge badge-danger">Отклонено</span>
                                    @endif
                                </td>
                                <td>{{ $req->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('university.requests.show', $req) }}" 
                                           class="btn btn-sm btn-info" title="Просмотр">
                                            <span class="material-icons">visibility</span>
                                        </a>
                                        @if($req->status === 'pending')
                                            <a href="{{ route('university.requests.edit', $req) }}" 
                                               class="btn btn-sm btn-warning" title="Редактировать">
                                                <span class="material-icons">edit</span>
                                            </a>
                                            <form action="{{ route('university.requests.delete', $req) }}" 
                                                  method="POST" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Вы уверены, что хотите удалить эту заявку?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить">
                                                    <span class="material-icons">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Пагинация -->
            <div class="pagination-wrapper">
                {{ $requests->appends(request()->except('page'))->links() }}
            </div>
        @else
            <div class="empty-state">
                <span class="material-icons">inbox</span>
                <p>Заявок пока нет</p>
                <a href="{{ route('university.requests.create') }}" class="btn btn-primary">Создать первую заявку</a>
            </div>
        @endif
    </div>
</div>

<style>
.badge-conversion {
    padding: 4px 12px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
}
</style>
@endsection

