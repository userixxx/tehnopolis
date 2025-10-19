@extends('layouts.app')

@section('title', $vacancy->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/technopolis.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
<div class="page-header-actions">
    <a href="{{ route('vacancies.public') }}" class="btn btn-primary">
        <span class="material-icons">arrow_back</span>
        Назад к списку
    </a>
</div>

<div class="hr-content-grid mt-3">
    <!-- Основная информация -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">info</span>
                Основная информация
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">title</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Название</div>
                        <div class="info-value">{{ $vacancy->title }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">business</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Компания</div>
                        <div class="info-value">{{ $vacancy->company->name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">category</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Специализация</div>
                        <div class="info-value">{{ $vacancy->specialization->name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Тип занятости</div>
                        <div class="info-value">{{ \App\Enums\EmploymentType::safeLabel($vacancy->employment_type) }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">trending_up</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Опыт работы</div>
                        <div class="info-value">{{ \App\Enums\ExperienceLevel::safeLabel($vacancy->experience_level) }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">attach_money</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Зарплата</div>
                        <div class="info-value">
                            @if($vacancy->salary_min && $vacancy->salary_max)
                                {{ number_format($vacancy->salary_min) }} - {{ number_format($vacancy->salary_max) }} ₽
                            @elseif($vacancy->salary_min)
                                от {{ number_format($vacancy->salary_min) }} ₽
                            @elseif($vacancy->salary_max)
                                до {{ number_format($vacancy->salary_max) }} ₽
                            @else
                                По договоренности
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">location_on</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Локация</div>
                        <div class="info-value">
                            {{ $vacancy->location }}
                            @if($vacancy->is_remote)
                                <span class="badge badge-success ml-2">Удаленно</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Описание вакансии -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">description</span>
                Описание вакансии
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-text">
                {!! nl2br(e($vacancy->description)) !!}
            </div>
        </div>
    </div>
    
    <!-- Требования -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">assignment</span>
                Требования
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-text">
                {!! nl2br(e($vacancy->requirements)) !!}
            </div>
        </div>
    </div>
    
    <!-- Обязанности -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">work_outline</span>
                Обязанности
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-text">
                {!! nl2br(e($vacancy->responsibilities)) !!}
            </div>
        </div>
    </div>
    
    <!-- Форма отклика -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">send</span>
                Откликнуться на вакансию
            </h3>
        </div>
        <div class="hr-content-card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="material-icons">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <span class="material-icons">error</span>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('applications.store', $vacancy) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="full_name" class="form-label">ФИО *</label>
                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                           id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Телефон *</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="resume" class="form-label">Резюме (PDF, DOC, DOCX)</label>
                    <input type="file" class="form-control @error('resume') is-invalid @enderror" 
                           id="resume" name="resume" accept=".pdf,.doc,.docx">
                    <div class="form-text">Максимальный размер файла: 10 МБ</div>
                    @error('resume')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Дополнительная информация</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3" placeholder="Расскажите о себе, своих навыках и мотивации">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <span class="material-icons">send</span>
                    Отправить отклик
                </button>
            </form>
        </div>
    </div>
    
    <!-- Информация о компании -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">business</span>
                О компании
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="company-info">
                <h4 class="company-name">{{ $vacancy->company->name }}</h4>
                
                @if($vacancy->company->description)
                    <div class="company-description">
                        {{ $vacancy->company->description }}
                    </div>
                @endif
                
                <div class="company-contacts">
                    @if($vacancy->company->email)
                        <div class="contact-item">
                            <span class="material-icons">email</span>
                            <a href="mailto:{{ $vacancy->company->email }}">{{ $vacancy->company->email }}</a>
                        </div>
                    @endif
                    
                    @if($vacancy->company->phone)
                        <div class="contact-item">
                            <span class="material-icons">phone</span>
                            <a href="tel:{{ $vacancy->company->phone }}">{{ $vacancy->company->phone }}</a>
                        </div>
                    @endif
                    
                    @if($vacancy->company->website)
                        <div class="contact-item">
                            <span class="material-icons">language</span>
                            <a href="{{ $vacancy->company->website }}" target="_blank">Веб-сайт</a>
                        </div>
                    @endif
                    
                    @if($vacancy->company->address)
                        <div class="contact-item">
                            <span class="material-icons">location_on</span>
                            {{ $vacancy->company->address }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Похожие вакансии -->
    @if($similarVacancies->count() > 0)
        <div class="hr-content-card">
            <div class="hr-content-card-header">
                <h3 class="hr-content-card-title">
                    <span class="material-icons">work</span>
                    Похожие вакансии
                </h3>
            </div>
            <div class="hr-content-card-body">
                <div class="similar-vacancies">
                    @foreach($similarVacancies as $similar)
                        <div class="similar-vacancy-item">
                            <h6 class="similar-vacancy-title">
                                <a href="{{ route('vacancies.show', $similar) }}">
                                    {{ Str::limit($similar->title, 40) }}
                                </a>
                            </h6>
                            <div class="similar-vacancy-meta">
                                <span class="similar-vacancy-company">{{ $similar->company->name }}</span>
                                <span class="similar-vacancy-location">{{ $similar->location }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
