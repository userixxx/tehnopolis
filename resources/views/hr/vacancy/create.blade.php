@extends('layouts.app')

@section('title', 'Создать вакансию')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <h1>Создать вакансию</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('hr.vacancies') }}" class="btn btn-secondary">
            <span class="material-icons">arrow_back</span>
            Назад к списку
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons">add</span>
                    Новая вакансия
                </h3>
            </div>
            <form action="{{ route('hr.vacancies.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Название вакансии *</label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="specialization_id" class="form-label">Специализация *</label>
                                <select name="specialization_id" id="specialization_id" class="form-control @error('specialization_id') is-invalid @enderror" required>
                                    <option value="">Выберите специализацию</option>
                                    @foreach($specializations as $specialization)
                                        <option value="{{ $specialization->id }}" {{ old('specialization_id') == $specialization->id ? 'selected' : '' }}>
                                            {{ $specialization->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('specialization_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание *</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="4" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="requirements" class="form-label">Требования *</label>
                        <textarea name="requirements" id="requirements" class="form-control @error('requirements') is-invalid @enderror" 
                                  rows="4" required>{{ old('requirements') }}</textarea>
                        @error('requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="responsibilities" class="form-label">Обязанности *</label>
                        <textarea name="responsibilities" id="responsibilities" class="form-control @error('responsibilities') is-invalid @enderror" 
                                  rows="4" required>{{ old('responsibilities') }}</textarea>
                        @error('responsibilities')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ai_prompt" class="form-label">AI Prompt (опционально)</label>
                        <textarea name="ai_prompt" id="ai_prompt" class="form-control @error('ai_prompt') is-invalid @enderror"
                                  rows="3" placeholder="Ищем веб разработчика который умеет писать интернет-магазины на PHP. Опыт от 2х лет">{{ old('ai_prompt') }}</textarea>
                        @error('ai_prompt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="salary_min" class="form-label">Зарплата от (₽)</label>
                                <input type="number" name="salary_min" id="salary_min" class="form-control @error('salary_min') is-invalid @enderror" 
                                       value="{{ old('salary_min') }}" min="0">
                                @error('salary_min')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="salary_max" class="form-label">Зарплата до (₽)</label>
                                <input type="number" name="salary_max" id="salary_max" class="form-control @error('salary_max') is-invalid @enderror" 
                                       value="{{ old('salary_max') }}" min="0">
                                @error('salary_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="employment_type" class="form-label">Тип занятости *</label>
                                <select name="employment_type" id="employment_type" class="form-control @error('employment_type') is-invalid @enderror" required>
                                    <option value="">Выберите тип</option>
                                    @foreach(\App\Enums\EmploymentType::options() as $value => $label)
                                        <option value="{{ $value }}" {{ old('employment_type') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="experience_level" class="form-label">Опыт работы *</label>
                                <select name="experience_level" id="experience_level" class="form-control @error('experience_level') is-invalid @enderror" required>
                                    <option value="">Выберите опыт</option>
                                    @foreach(\App\Enums\ExperienceLevel::options() as $value => $label)
                                        <option value="{{ $value }}" {{ old('experience_level') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('experience_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="location" class="form-label">Локация *</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                       value="{{ old('location') }}" required>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_remote" id="is_remote" class="form-check-input" 
                                   value="1" {{ old('is_remote') ? 'checked' : '' }}>
                            <label for="is_remote" class="form-check-label">
                                Возможна удаленная работа
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <span class="material-icons">save</span>
                            Создать вакансию
                        </button>
                        <a href="{{ route('hr.vacancies') }}" class="btn btn-secondary">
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
                <p>После создания вакансия будет отправлена на модерацию администратору.</p>
                <p>После одобрения вакансия станет доступна для просмотра соискателями.</p>
                
                <h5>Статусы вакансий:</h5>
                <ul class="list-unstyled">
                    <li><span class="badge bg-yellow-100 text-yellow-800">На модерации</span> - ожидает проверки</li>
                    <li><span class="badge bg-green-100 text-green-800">Опубликована</span> - доступна соискателям</li>
                    <li><span class="badge bg-red-100 text-red-800">Отклонена</span> - требует исправлений</li>
                    <li><span class="badge bg-gray-100 text-gray-800">Закрыта</span> - неактивна</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
