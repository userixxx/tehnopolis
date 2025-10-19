@extends('layouts.app')

@section('title', 'Сообщение')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Сообщение</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('messages.conversation', ['user' => $message->sender_id === auth()->id() ? $message->recipient : $message->sender, 'vacancy' => $message->related_vacancy_id]) }}" 
           class="btn btn-primary">
            <span class="material-icons">reply</span>
            Ответить
        </a>
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-between align-center">
            <div>
                <h3 class="card-title">{{ $message->subject ?? 'Без темы' }}</h3>
                <div class="text-muted" style="font-size: 14px; margin-top: 4px;">
                    <strong>От:</strong> {{ $message->sender->full_name }}
                    @if($message->sender->company)
                        ({{ $message->sender->company->name }})
                    @endif
                    <br>
                    <strong>Кому:</strong> {{ $message->recipient->full_name }}
                    @if($message->recipient->company)
                        ({{ $message->recipient->company->name }})
                    @endif
                    <br>
                    <strong>Дата:</strong> {{ $message->created_at->format('d.m.Y H:i') }}
                </div>
            </div>
            <div>
                @if($message->is_read)
                    <span class="badge badge-success">Прочитано</span>
                @else
                    <span class="badge badge-warning">Новое</span>
                @endif
            </div>
        </div>
    </div>
    
    <div class="card-body">
        @if($message->relatedVacancy)
            <div class="alert alert-info mb-3">
                <span class="material-icons">work</span>
                Связано с вакансией: 
                <a href="{{ route('vacancies.show', $message->relatedVacancy) }}" class="text-primary">
                    {{ $message->relatedVacancy->title }}
                </a>
            </div>
        @endif
        
        @if($message->relatedApplication)
            <div class="alert alert-info mb-3">
                <span class="material-icons">description</span>
                Связано с заявкой #{{ $message->relatedApplication->id }}
            </div>
        @endif
        
        <div style="white-space: pre-wrap; line-height: 1.6;">{{ $message->body }}</div>
    </div>
    
    <div class="card-footer">
        <a href="{{ route('messages.conversation', ['user' => $message->sender_id === auth()->id() ? $message->recipient : $message->sender, 'vacancy' => $message->related_vacancy_id]) }}" 
           class="btn btn-primary">
            <span class="material-icons">reply</span>
            Ответить
        </a>
    </div>
</div>
@endsection

