@extends('layouts.app')

@section('title', 'Стажировки')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Стажировки</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('university.dashboard') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
        </a>
        <a href="{{ route('university.internships.create') }}" class="btn btn-primary">
            <span class="material-icons">add</span>
            Подать заявку на стажировку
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
    <form method="GET" action="{{ route('university.internships') }}" class="d-flex gap-2 align-end">
        <div>
            <label for="status" class="form-label">Статус:</label>
            <select name="status" id="status" class="form-control">
                <option value="">Все статусы</option>
                @foreach(\App\Enums\InternshipStatus::options() as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label for="search" class="form-label">Поиск:</label>
            <input type="text" name="search" id="search" class="form-control" 
                   value="{{ request('search') }}" placeholder="Имя студента или ВУЗ">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <span class="material-icons">search</span>
            Поиск
        </button>
        
        <a href="{{ route('university.internships') }}" class="btn btn-outline">
            <span class="material-icons">clear</span>
            Сбросить
        </a>
    </form>
</div>

<!-- Список стажировок -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="material-icons">school</span>
            Стажировки ({{ $internships->total() }})
        </h3>
    </div>
    
    @if($internships->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Студент</th>
                        <th>ВУЗ</th>
                        <th>Вакансия</th>
                        <th>Статус</th>
                        <th>Дата подачи</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($internships as $internship)
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $internship->student_name }}</strong>
                                    <small class="text-muted">{{ $internship->student_email }}</small>
                                </div>
                            </td>
                            <td>{{ $internship->university_name }}</td>
                            <td>
                                <a href="{{ route('university.internships.show', $internship) }}" 
                                   style="color: var(--red); text-decoration: none;">
                                    {{ Str::limit($internship->vacancy->title, 40) }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ \App\Enums\InternshipStatus::from($internship->status)->badgeClass() }}">
                                    {{ \App\Enums\InternshipStatus::from($internship->status)->label() }}
                                </span>
                            </td>
                            <td>{{ $internship->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('university.internships.show', $internship) }}" 
                                       class="btn btn-sm btn-outline">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    
                                    @if($internship->status === \App\Enums\InternshipStatus::PENDING->value)
                                        <a href="{{ route('university.internships.edit', $internship) }}" 
                                           class="btn btn-sm btn-outline">
                                            <span class="material-icons">edit</span>
                                        </a>
                                        
                                        <form action="{{ route('university.internships.delete', $internship) }}" method="POST" 
                                              class="inline" onsubmit="return confirm('Вы уверены, что хотите удалить эту заявку?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-error">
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
        <div class="card-footer">
            {{ $internships->links() }}
        </div>
    @else
        <div class="text-center p-4">
            <span class="material-icons" style="font-size: 48px; color: var(--textGray);">
                school_off
            </span>
            <p style="color: var(--textGray); margin-top: 16px;">
                У вас пока нет заявок на стажировки
            </p>
            <a href="{{ route('university.internships.create') }}" class="btn btn-primary">
                <span class="material-icons">add</span>
                Подать первую заявку
            </a>
        </div>
    @endif
</div>
@endsection
