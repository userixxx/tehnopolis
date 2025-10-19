@extends('layouts.app')

@section('title', 'Журнал активности')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Журнал активности</h1>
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
    <form method="GET" action="{{ route('admin.activity-logs') }}" class="d-flex gap-2 align-end">
        <div>
            <label for="search" class="form-label">Поиск:</label>
            <input type="text" name="search" id="search" class="form-control" 
                   value="{{ request('search') }}" placeholder="Описание действия">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <span class="material-icons">search</span>
            Поиск
        </button>
        
        <a href="{{ route('admin.activity-logs') }}" class="btn btn-outline">
            <span class="material-icons">clear</span>
            Сбросить
        </a>
    </form>
</div>

<!-- Список логов -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">history</span>
            Журнал активности ({{ $logs->total() }})
        </h3>
    </div>
    
    @if($logs->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Действие</th>
                        <th>Объект</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>
                                @if($log->causer)
                                    <div class="d-flex align-center gap-2">
                                        <span class="material-icons">person</span>
                                        {{ $log->causer->name }}
                                        <span class="badge badge-sm">{{ $log->causer->role }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">Система</span>
                                @endif
                            </td>
                            <td>{{ $log->description }}</td>
                            <td>
                                @if($log->subject)
                                    <span class="badge badge-outline">
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span>{{ $log->created_at->format('d.m.Y') }}</span>
                                    <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Пагинация -->
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
    @else
        <div class="text-center p-4">
            <span class="material-icons" style="font-size: 48px; color: var(--textGray);">
                history
            </span>
            <p style="color: var(--textGray); margin-top: 16px;">
                Записи в журнале не найдены
            </p>
        </div>
    @endif
</div>
@endsection
