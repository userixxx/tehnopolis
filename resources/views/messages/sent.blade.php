@extends('layouts.app')

@section('title', 'Отправленные сообщения')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Отправленные сообщения</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('messages.index') }}" class="btn btn-outline">
            <span class="material-icons">inbox</span>
            Входящие
        </a>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад
        </a>
    </div>
</div>

<!-- Список отправленных сообщений -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">send</span>
            Отправленные сообщения ({{ $messages->total() }})
        </h3>
    </div>
    
    @if($messages->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Получатель</th>
                        <th>Тема</th>
                        <th>Связано с</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $message->recipient->full_name }}</strong>
                                    <small class="text-muted">
                                        {{ $message->recipient->role === 'hr' ? 'HR' : 'ВУЗ' }}
                                        @if($message->recipient->company)
                                            - {{ $message->recipient->company->name }}
                                        @endif
                                    </small>
                                </div>
                            </td>
                            <td>
                                @if($message->subject)
                                    {{ $message->subject }}
                                @else
                                    <span class="text-muted">Без темы</span>
                                @endif
                            </td>
                            <td>
                                @if($message->relatedVacancy)
                                    <a href="{{ route('vacancies.show', $message->relatedVacancy) }}" 
                                       class="text-primary">
                                        {{ Str::limit($message->relatedVacancy->title, 30) }}
                                    </a>
                                @elseif($message->relatedApplication)
                                    <span class="text-muted">Заявка #{{ $message->relatedApplication->id }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge badge-success">Прочитано</span>
                                    <br>
                                    <small class="text-muted">{{ $message->read_at->format('d.m.Y H:i') }}</small>
                                @else
                                    <span class="badge badge-warning">Не прочитано</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ $message->created_at->format('d.m.Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('messages.show', $message) }}" 
                                       class="btn btn-sm btn-outline">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    <a href="{{ route('messages.conversation', [
                                        'user' => $message->recipient,
                                        'vacancy' => $message->related_vacancy_id
                                    ]) }}" class="btn btn-sm btn-primary">
                                        <span class="material-icons">reply</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Пагинация -->
        <div class="card-footer">
            {{ $messages->links() }}
        </div>
    @else
        <div class="card-body text-center py-5">
            <span class="material-icons text-muted" style="font-size: 4rem;">send</span>
            <h3 class="text-muted mt-3">Нет отправленных сообщений</h3>
            <p class="text-muted">Вы пока не отправляли сообщений.</p>
        </div>
    @endif
</div>
@endsection
