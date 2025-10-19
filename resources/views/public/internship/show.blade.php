@extends('layouts.app')

@section('title', $internship->title)

@section('content')
<!-- Заголовок страницы -->
<div class="page-header-actions">
    <a href="{{ route('internships.public') }}" class="btn btn-primary">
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
                        <div class="info-value">{{ $internship->title }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">business</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Компания</div>
                        <div class="info-value">{{ $internship->company?->name ?? 'Не указана' }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">category</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Специализация</div>
                        <div class="info-value">{{ $internship->specialization->name }}</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Длительность</div>
                        <div class="info-value">
                            {{ $internship->duration_months ? $internship->duration_months . ' месяцев' : 'Не указана' }}
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <span class="material-icons">attach_money</span>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Стипендия</div>
                        <div class="info-value">
                            @if($internship->stipend)
                                {{ number_format($internship->stipend) }} ₽/месяц
                            @else
                                Не предусмотрена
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
                            {{ $internship->location }}
                            @if($internship->is_remote)
                                <span class="badge badge-success ml-2">Удаленно</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($internship->start_date)
                    <div class="info-item">
                        <div class="info-icon">
                            <span class="material-icons">event</span>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Дата начала</div>
                            <div class="info-value">{{ $internship->start_date->format('d.m.Y') }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Описание стажировки -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">description</span>
                Описание стажировки
            </h3>
        </div>
        <div class="hr-content-card-body">
            <div class="content-text">
                {!! nl2br(e($internship->description)) !!}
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
                {!! nl2br(e($internship->requirements)) !!}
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
                {!! nl2br(e($internship->responsibilities)) !!}
            </div>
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
                <h4 class="company-name">{{ $internship->company?->name ?? 'Не указана' }}</h4>
                
                @if($internship->company?->description)
                    <div class="company-description">
                        {{ $internship->company->description }}
                    </div>
                @endif
                
                <div class="company-contacts">
                    @if($internship->company?->email)
                        <div class="contact-item">
                            <span class="material-icons">email</span>
                            <a href="mailto:{{ $internship->company->email }}">{{ $internship->company->email }}</a>
                        </div>
                    @endif
                    
                    @if($internship->company?->phone)
                        <div class="contact-item">
                            <span class="material-icons">phone</span>
                            <a href="tel:{{ $internship->company->phone }}">{{ $internship->company->phone }}</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Похожие стажировки -->
    @if($similarInternships->count() > 0)
        <div class="hr-content-card">
            <div class="hr-content-card-header">
                <h3 class="hr-content-card-title">
                    <span class="material-icons">school</span>
                    Похожие стажировки
                </h3>
            </div>
            <div class="hr-content-card-body">
                <div class="similar-vacancies">
                    @foreach($similarInternships as $similar)
                        <div class="similar-vacancy-item">
                            <h6 class="similar-vacancy-title">
                                <a href="{{ route('internships.show', $similar) }}">
                                    {{ Str::limit($similar->title, 40) }}
                                </a>
                            </h6>
                            <div class="similar-vacancy-meta">
                                <span class="similar-vacancy-company">{{ $similar->company?->name ?? 'Компания' }}</span>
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
