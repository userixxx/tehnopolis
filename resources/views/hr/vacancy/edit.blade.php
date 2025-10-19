@extends('layouts.app')

@section('title', 'Редактировать вакансию - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок страницы -->
    <div class="page-header-actions">
        <a href="{{ route('hr.vacancies.show', $vacancy) }}" class="btn btn-primary">
            <span class="material-icons">arrow_back</span>
            Назад к вакансии
        </a>
    </div>

<div class="hr-content-grid mt-3">
    <!-- Основная форма -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">edit</span>
                Редактирование вакансии
            </h3>
        </div>
        <div class="hr-content-card-body mt-4">
            <form action="{{ route('hr.vacancies.update', $vacancy) }}" method="POST" class="vacancy-form">
                @csrf
                @method('PUT')
                
                <!-- Основная информация -->
                <div class="form-section">
                    <h4 class="form-section-title">Основная информация</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title" class="form-label">
                                <span class="material-icons">title</span>
                                Название вакансии *
                            </label>
                            <input type="text" name="title" id="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $vacancy->title) }}" 
                                   placeholder="Например: Frontend разработчик"
                                   required>
                            @error('title')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="specialization_id" class="form-label">
                                <span class="material-icons">category</span>
                                Специализация *
                            </label>
                            <select name="specialization_id" id="specialization_id" 
                                    class="form-control @error('specialization_id') is-invalid @enderror" required>
                                <option value="">Выберите специализацию</option>
                                @foreach($specializations as $specialization)
                                    <option value="{{ $specialization->id }}" 
                                            {{ old('specialization_id', $vacancy->specialization_id) == $specialization->id ? 'selected' : '' }}>
                                        {{ $specialization->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('specialization_id')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Описание -->
                <div class="form-section">
                    <h4 class="form-section-title">Описание вакансии</h4>
                    <div class="form-group">
                        <label for="description" class="form-label">
                            <span class="material-icons">description</span>
                            Описание *
                        </label>
                        <textarea name="description" id="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="6" 
                                  placeholder="Опишите вакансию, что делает компания, чем занимается команда..."
                                  required>{{ old('description', $vacancy->description) }}</textarea>
                        @error('description')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Требования и обязанности -->
                <div class="form-section">
                    <h4 class="form-section-title">Требования и обязанности</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="requirements" class="form-label">
                                <span class="material-icons">checklist</span>
                                Требования *
                            </label>
                            <textarea name="requirements" id="requirements" 
                                      class="form-control @error('requirements') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="Какие навыки и опыт нужны кандидату..."
                                      required>{{ old('requirements', $vacancy->requirements) }}</textarea>
                            @error('requirements')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="responsibilities" class="form-label">
                                <span class="material-icons">work</span>
                                Обязанности *
                            </label>
                            <textarea name="responsibilities" id="responsibilities" 
                                      class="form-control @error('responsibilities') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="Что будет делать кандидат на этой позиции..."
                                      required>{{ old('responsibilities', $vacancy->responsibilities) }}</textarea>
                            @error('responsibilities')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="ai_prompt" class="form-label">
                                <span class="material-icons">smart_toy</span>
                                AI Prompt (опционально)
                            </label>
                            <textarea name="ai_prompt" id="ai_prompt"
                                      class="form-control @error('ai_prompt') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Ищем веб разработчика который умеет писать интернет-магазины на PHP. Опыт от 2х лет">{{ old('ai_prompt', $vacancy->ai_prompt) }}</textarea>
                            @error('ai_prompt')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Условия работы -->
                <div class="form-section">
                    <h4 class="form-section-title">Условия работы</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="salary_min" class="form-label">
                                <span class="material-icons">attach_money</span>
                                Зарплата от (₽)
                            </label>
                            <input type="number" name="salary_min" id="salary_min" 
                                   class="form-control @error('salary_min') is-invalid @enderror" 
                                   value="{{ old('salary_min', $vacancy->salary_min) }}" 
                                   min="0" 
                                   placeholder="50000">
                            @error('salary_min')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="salary_max" class="form-label">
                                <span class="material-icons">attach_money</span>
                                Зарплата до (₽)
                            </label>
                            <input type="number" name="salary_max" id="salary_max" 
                                   class="form-control @error('salary_max') is-invalid @enderror" 
                                   value="{{ old('salary_max', $vacancy->salary_max) }}" 
                                   min="0" 
                                   placeholder="100000">
                            @error('salary_max')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="employment_type" class="form-label">
                                <span class="material-icons">schedule</span>
                                Тип занятости *
                            </label>
                            <select name="employment_type" id="employment_type" 
                                    class="form-control @error('employment_type') is-invalid @enderror" required>
                                <option value="">Выберите тип</option>
                                @foreach(\App\Enums\EmploymentType::options() as $value => $label)
                                    <option value="{{ $value }}" 
                                            {{ old('employment_type', $vacancy->employment_type) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employment_type')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="experience_level" class="form-label">
                                <span class="material-icons">trending_up</span>
                                Опыт работы *
                            </label>
                            <select name="experience_level" id="experience_level" 
                                    class="form-control @error('experience_level') is-invalid @enderror" required>
                                <option value="">Выберите опыт</option>
                                @foreach(\App\Enums\ExperienceLevel::options() as $value => $label)
                                    <option value="{{ $value }}" 
                                            {{ old('experience_level', $vacancy->experience_level) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('experience_level')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="location" class="form-label">
                                <span class="material-icons">location_on</span>
                                Локация *
                            </label>
                            <input type="text" name="location" id="location" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   value="{{ old('location', $vacancy->location) }}" 
                                   placeholder="Москва, Санкт-Петербург..."
                                   required>
                            @error('location')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_remote" id="is_remote" 
                                           value="1" {{ old('is_remote', $vacancy->is_remote) ? 'checked' : '' }}>
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-text">
                                        <span class="material-icons">home_work</span>
                                        Возможна удаленная работа
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Кнопки действий -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons">save</span>
                        Сохранить изменения
                    </button>
                    <a href="{{ route('hr.vacancies.show', $vacancy) }}" class="btn btn-outline">
                        <span class="material-icons">close</span>
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
    
</div>

@push('styles')
<style>
/* Стили для страницы редактирования вакансии */
.page-header {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 24px;
    box-shadow: 0 8px 32px rgba(208, 14, 70, 0.3);
}

.page-header-content {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 20px;
}

.page-header-icon {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.page-header-icon .material-icons {
    font-size: 32px;
    color: white;
}

.page-header-text {
    flex: 1;
}

.page-header-title {
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: white;
}

.page-header-subtitle {
    font-size: 16px;
    margin: 0;
    color: rgba(255, 255, 255, 0.8);
}

.page-header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.hr-content-grid {
    display: grid;
    grid-template-columns: 2fr;
    gap: 24px;
}

@media (max-width: 768px) {
    .hr-content-grid {
        grid-template-columns: 1fr;
    }
}

/* Форма */
.vacancy-form {
    padding: 0;
}

.form-section {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f1f3f4;
}

.form-section:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
}

.form-section-title {
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 20px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-section-title::before {
    content: '';
    width: 4px;
    height: 24px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 2px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row:last-child {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 16px;
    }
}

.form-group {
    display: flex;
    margin: 0 10px;
    flex-direction: column;
    gap: 8px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2C3E50;
    font-size: 14px;
}

.form-label .material-icons {
    font-size: 18px;
    color: #D00E46;
}

.form-control {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
    background: white;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: #D00E46;
    box-shadow: 0 0 0 3px rgba(208, 14, 70, 0.1);
}

.form-control.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
}

.form-error {
    color: #dc3545;
    font-size: 12px;
    font-weight: 500;
    margin-top: 4px;
}

/* Чекбокс */
.checkbox-group {
    margin-top: 8px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-weight: 500;
    color: #2C3E50;
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkbox-custom {
    width: 20px;
    height: 20px;
    border: 2px solid #e9ecef;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    background: white;
}

.checkbox-label input[type="checkbox"]:checked + .checkbox-custom {
    background: #D00E46;
    border-color: #D00E46;
}

.checkbox-label input[type="checkbox"]:checked + .checkbox-custom::after {
    content: '✓';
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.checkbox-text {
    display: flex;
    align-items: center;
    gap: 8px;
}

.checkbox-text .material-icons {
    font-size: 18px;
    color: #D00E46;
}

/* Кнопки действий */
.form-actions {
    display: flex;
    gap: 16px;
    padding-top: 24px;
    border-top: 1px solid #f1f3f4;
    margin: 12px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 2px solid transparent;
    cursor: pointer;
    font-size: 14px;
}

.btn-primary {
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    color: white;
    box-shadow: 0 2px 4px rgba(208, 14, 70, 0.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #8B0000 0%, #D00E46 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(208, 14, 70, 0.3);
}

.btn-outline {
    background: white;
    color: #6c757d;
    border-color: #e9ecef;
}

.btn-outline:hover {
    background: #f8f9fa;
    color: #2C3E50;
    border-color: #dee2e6;
}

/* Информационная панель */
.info-section {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border-left: 4px solid #D00E46;
}

.info-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.info-icon .material-icons {
    font-size: 20px;
}

.info-content {
    flex: 1;
}

.info-text {
    margin: 0;
    color: #2C3E50;
    font-size: 14px;
    line-height: 1.5;
}

.status-info {
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.status-title {
    font-size: 16px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0 0 12px 0;
}

.status-badge {
    display: flex;
    align-items: center;
}

.rejection-info {
    padding: 20px;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-radius: 12px;
    border: 1px solid #fecaca;
}

.rejection-title {
    font-size: 16px;
    font-weight: 600;
    color: #dc2626;
    margin: 0 0 12px 0;
}

.rejection-content {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.rejection-icon {
    width: 32px;
    height: 32px;
    background: #dc2626;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.rejection-icon .material-icons {
    font-size: 18px;
}

.rejection-text {
    margin: 0;
    color: #991b1b;
    font-size: 14px;
    line-height: 1.5;
}

/* Адаптивность */
@media (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .page-header-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .page-header-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush
@endsection