@extends('layouts.app')

@section('title', 'Детали заявки на стажировку')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Детали заявки на стажировку</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('university.internships') }}" class="btn btn-secondary">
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
                    <span class="material-icons">person</span>
                    {{ $internship->student_name }}
                </h3>
                <span class="badge {{ \App\Enums\InternshipStatus::from($internship->status)->badgeClass() }}">
                    {{ \App\Enums\InternshipStatus::from($internship->status)->label() }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Информация о студенте</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Имя:</strong></td>
                                <td>{{ $internship->student_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>
                                    <a href="mailto:{{ $internship->student_email }}">
                                        {{ $internship->student_email }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Телефон:</strong></td>
                                <td>
                                    @if($internship->student_phone)
                                        <a href="tel:{{ $internship->student_phone }}">
                                            {{ $internship->student_phone }}
                                        </a>
                                    @else
                                        Не указан
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Курс:</strong></td>
                                <td>{{ $internship->student_course }} курс</td>
                            </tr>
                            <tr>
                                <td><strong>Специализация:</strong></td>
                                <td>{{ $internship->student_specialization }}</td>
                            </tr>
                            <tr>
                                <td><strong>ВУЗ:</strong></td>
                                <td>{{ $internship->university_name }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Информация о вакансии</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Вакансия:</strong></td>
                                <td>{{ $internship->vacancy->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>Компания:</strong></td>
                                <td>{{ $internship->vacancy->company->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Специализация:</strong></td>
                                <td>{{ $internship->vacancy->specialization->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Локация:</strong></td>
                                <td>{{ $internship->vacancy->location }}</td>
                            </tr>
                            <tr>
                                <td><strong>Дата подачи:</strong></td>
                                <td>{{ $internship->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Статус:</strong></td>
                                <td>
                                    <span class="badge {{ \App\Enums\InternshipStatus::from($internship->status)->badgeClass() }}">
                                        {{ \App\Enums\InternshipStatus::from($internship->status)->label() }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($internship->motivation_letter)
                    <div class="mt-3">
                        <h5>Мотивационное письмо</h5>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($internship->motivation_letter)) !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Резюме -->
        @if($internship->resume_file_path)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <span class="material-icons">description</span>
                        Резюме студента
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-center gap-2">
                        <span class="material-icons">picture_as_pdf</span>
                        <span>{{ basename($internship->resume_file_path) }}</span>
                        <a href="{{ Storage::url($internship->resume_file_path) }}" 
                           target="_blank" class="btn btn-sm btn-outline">
                            <span class="material-icons">download</span>
                            Скачать
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Действия -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">settings</span>
                    Действия
                </h3>
            </div>
            <div class="card-body">
                @if($internship->status === \App\Enums\InternshipStatus::PENDING->value)
                    <a href="{{ route('university.internships.edit', $internship) }}" class="btn btn-outline w-100 mb-2">
                        <span class="material-icons">edit</span>
                        Редактировать
                    </a>
                    
                    <form action="{{ route('university.internships.delete', $internship) }}" method="POST" 
                          onsubmit="return confirm('Вы уверены, что хотите удалить эту заявку?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error w-100">
                            <span class="material-icons">delete</span>
                            Удалить
                        </button>
                    </form>
                @endif
                
                <div class="mt-3">
                    <h6>Контактные действия:</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="mailto:{{ $internship->student_email }}" class="btn btn-outline">
                            <span class="material-icons">email</span>
                            Написать студенту
                        </a>
                        
                        @if($internship->student_phone)
                            <a href="tel:{{ $internship->student_phone }}" class="btn btn-outline">
                                <span class="material-icons">phone</span>
                                Позвонить студенту
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
