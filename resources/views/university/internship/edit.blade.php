@extends('layouts.app')

@section('title', 'Редактировать заявку на стажировку')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Редактировать заявку на стажировку</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('university.internships.show', $internship) }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад к заявке
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">edit</span>
                    Редактирование заявки
                </h3>
            </div>
            <form action="{{ route('university.internships.update', $internship) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label for="vacancy_id" class="form-label">Вакансия для стажировки *</label>
                        <select name="vacancy_id" id="vacancy_id" class="form-control @error('vacancy_id') is-invalid @enderror" required>
                            <option value="">Выберите вакансию</option>
                            @foreach($availableVacancies as $vacancy)
                                <option value="{{ $vacancy->id }}" {{ old('vacancy_id', $internship->vacancy_id) == $vacancy->id ? 'selected' : '' }}>
                                    {{ $vacancy->title }} - {{ $vacancy->company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vacancy_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_name" class="form-label">Имя студента *</label>
                                <input type="text" name="student_name" id="student_name" class="form-control @error('student_name') is-invalid @enderror" 
                                       value="{{ old('student_name', $internship->student_name) }}" required>
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_email" class="form-label">Email студента *</label>
                                <input type="email" name="student_email" id="student_email" class="form-control @error('student_email') is-invalid @enderror" 
                                       value="{{ old('student_email', $internship->student_email) }}" required>
                                @error('student_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_phone" class="form-label">Телефон студента</label>
                                <input type="tel" name="student_phone" id="student_phone" class="form-control @error('student_phone') is-invalid @enderror" 
                                       value="{{ old('student_phone', $internship->student_phone) }}">
                                @error('student_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_course" class="form-label">Курс *</label>
                                <select name="student_course" id="student_course" class="form-control @error('student_course') is-invalid @enderror" required>
                                    <option value="">Выберите курс</option>
                                    @for($i = 1; $i <= 6; $i++)
                                        <option value="{{ $i }}" {{ old('student_course', $internship->student_course) == $i ? 'selected' : '' }}>{{ $i }} курс</option>
                                    @endfor
                                </select>
                                @error('student_course')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="student_specialization" class="form-label">Специализация студента *</label>
                        <input type="text" name="student_specialization" id="student_specialization" class="form-control @error('student_specialization') is-invalid @enderror" 
                               value="{{ old('student_specialization', $internship->student_specialization) }}" required>
                        @error('student_specialization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="university_name" class="form-label">Название ВУЗа *</label>
                        <input type="text" name="university_name" id="university_name" class="form-control @error('university_name') is-invalid @enderror" 
                               value="{{ old('university_name', $internship->university_name) }}" required>
                        @error('university_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivation_letter" class="form-label">Мотивационное письмо</label>
                        <textarea name="motivation_letter" id="motivation_letter" class="form-control @error('motivation_letter') is-invalid @enderror" 
                                  rows="4">{{ old('motivation_letter', $internship->motivation_letter) }}</textarea>
                        @error('motivation_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="resume_file" class="form-label">Резюме студента</label>
                        <input type="file" name="resume_file" id="resume_file" class="form-control @error('resume_file') is-invalid @enderror" 
                               accept=".pdf,.doc,.docx">
                        <small class="form-text text-muted">Поддерживаемые форматы: PDF, DOC, DOCX. Максимальный размер: 2MB</small>
                        @if($internship->resume_file_path)
                            <div class="mt-2">
                                <small class="text-muted">Текущий файл: {{ basename($internship->resume_file_path) }}</small>
                            </div>
                        @endif
                        @error('resume_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <span class="material-icons">save</span>
                            Сохранить изменения
                        </button>
                        <a href="{{ route('university.internships.show', $internship) }}" class="btn btn-secondary">
                            Отмена
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">info</span>
                    Информация
                </h3>
            </div>
            <div class="card-body">
                <p>Заявку можно редактировать только в статусе "На рассмотрении".</p>
                
                <div class="alert alert-warning">
                    <strong>Текущий статус:</strong><br>
                    <span class="badge {{ \App\Enums\InternshipStatus::from($internship->status)->badgeClass() }}">
                        {{ \App\Enums\InternshipStatus::from($internship->status)->label() }}
                    </span>
                </div>
                
                @if($internship->status !== \App\Enums\InternshipStatus::PENDING->value)
                    <div class="alert alert-error">
                        <strong>Внимание:</strong> Заявка не может быть отредактирована в текущем статусе.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
