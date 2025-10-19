@extends('layouts.app')

@section('title', 'Редактировать заявку #' . $internshipRequest->id)

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Редактировать заявку #{{ $internshipRequest->id }}</h1>
        <a href="{{ route('university.requests.show', $internshipRequest) }}" class="btn btn-outline">
            <span class="material-icons">arrow_back</span>
            Назад
        </a>
    </div>

    <div class="content-card">
        <form method="POST" action="{{ route('university.requests.update', $internshipRequest) }}" id="requestForm">
            @csrf
            @method('PUT')

            <!-- Основная информация -->
            <div class="form-section">
                <h2 class="section-title">Основная информация</h2>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="university_name">Название учебного заведения <span class="required">*</span></label>
                        <input type="text" 
                               class="form-control @error('university_name') is-invalid @enderror" 
                               id="university_name" 
                               name="university_name" 
                               value="{{ old('university_name', $internshipRequest->university_name) }}" 
                               required>
                        @error('university_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="company_id">Компания <span class="required">*</span></label>
                        <select class="form-control @error('company_id') is-invalid @enderror" 
                                id="company_id" 
                                name="company_id" 
                                required>
                            <option value="">Выберите компанию</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $internshipRequest->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_person">Контактное лицо <span class="required">*</span></label>
                        <input type="text" 
                               class="form-control @error('contact_person') is-invalid @enderror" 
                               id="contact_person" 
                               name="contact_person" 
                               value="{{ old('contact_person', $internshipRequest->contact_person) }}" 
                               required>
                        @error('contact_person')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон <span class="required">*</span></label>
                        <input type="tel" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', $internshipRequest->phone) }}" 
                               required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $internshipRequest->email) }}" 
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Направления обучения -->
            <div class="form-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 class="section-title" style="margin: 0;">Направления обучения и студенты</h2>
                    <button type="button" class="btn btn-primary" onclick="addItem()">
                        <span class="material-icons">add</span>
                        Добавить направление
                    </button>
                </div>

                <div id="itemsContainer">
                    <!-- Здесь будут динамически добавляться блоки направлений -->
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">save</span>
                    Сохранить изменения
                </button>
                <a href="{{ route('university.requests.show', $internshipRequest) }}" class="btn btn-outline">Отмена</a>
            </div>
        </form>
    </div>
</div>

<style>
.form-section {
    margin-bottom: 30px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 12px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #1e293b;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 500;
    margin-bottom: 8px;
    color: #475569;
}

.required {
    color: #ef4444;
}

.item-block {
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    position: relative;
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
}

.item-number {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
}

.remove-item-btn {
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s;
}

.remove-item-btn:hover {
    background: #dc2626;
}

.reservation-section {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px dashed #cbd5e1;
}

.reservation-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 15px;
}

.reservation-header .material-icons {
    color: #3b82f6;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-start;
    margin-top: 30px;
}
</style>

<script>
let itemCounter = 0;
const existingItems = @json($internshipRequest->items);

// Загружаем существующие направления при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    existingItems.forEach((item, index) => {
        addItem(item);
    });
});

function addItem(existingData = null) {
    itemCounter++;
    const container = document.getElementById('itemsContainer');
    
    const itemHtml = `
        <div class="item-block" id="item-${itemCounter}">
            <div class="item-header">
                <span class="item-number">Направление #${itemCounter}</span>
                <button type="button" class="remove-item-btn" onclick="removeItem(${itemCounter})">
                    <span class="material-icons" style="font-size: 18px;">delete</span>
                    Удалить
                </button>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Специализация <span class="required">*</span></label>
                    <select class="form-control" name="items[${itemCounter}][specialization_id]" required>
                        <option value="">Выберите специализацию</option>
                        @foreach($specializations as $spec)
                            <option value="{{ $spec->id }}" ${existingData && existingData.specialization_id == {{ $spec->id }} ? 'selected' : ''}>{{ $spec->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Курс <span class="required">*</span></label>
                    <input type="text" 
                           class="form-control" 
                           name="items[${itemCounter}][course]" 
                           value="${existingData ? existingData.course : ''}"
                           placeholder="Например: 3 курс" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Количество студентов <span class="required">*</span></label>
                    <input type="number" 
                           class="form-control" 
                           name="items[${itemCounter}][students_planned]" 
                           value="${existingData ? existingData.students_planned : ''}"
                           min="1" 
                           required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Дата начала <span class="required">*</span></label>
                    <input type="date" 
                           class="form-control" 
                           name="items[${itemCounter}][start_date]" 
                           value="${existingData ? existingData.start_date : ''}"
                           required>
                </div>
                
                <div class="form-group">
                    <label>Дата окончания <span class="required">*</span></label>
                    <input type="date" 
                           class="form-control" 
                           name="items[${itemCounter}][end_date]" 
                           value="${existingData ? existingData.end_date : ''}"
                           required>
                </div>
            </div>

            <!-- Опциональная бронь -->
            <div class="reservation-section">
                <div class="reservation-header">
                    <span class="material-icons">bookmark</span>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 600;">Бронь компании (опционально)</h3>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Название компании</label>
                        <input type="text" 
                               class="form-control" 
                               name="items[${itemCounter}][reserved_company_name]" 
                               value="${existingData && existingData.reserved_company_name ? existingData.reserved_company_name : ''}"
                               placeholder="Компания для брони">
                    </div>
                    
                    <div class="form-group">
                        <label>Количество студентов</label>
                        <input type="number" 
                               class="form-control" 
                               name="items[${itemCounter}][reserved_students_count]" 
                               value="${existingData && existingData.reserved_students_count ? existingData.reserved_students_count : ''}"
                               min="1" 
                               placeholder="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Контактное лицо</label>
                        <input type="text" 
                               class="form-control" 
                               name="items[${itemCounter}][reserved_contact_person]"
                               value="${existingData && existingData.reserved_contact_person ? existingData.reserved_contact_person : ''}">
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" 
                               class="form-control" 
                               name="items[${itemCounter}][reserved_contact_phone]"
                               value="${existingData && existingData.reserved_contact_phone ? existingData.reserved_contact_phone : ''}">
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" 
                               class="form-control" 
                               name="items[${itemCounter}][reserved_contact_email]"
                               value="${existingData && existingData.reserved_contact_email ? existingData.reserved_contact_email : ''}">
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', itemHtml);
}

function removeItem(id) {
    const item = document.getElementById(`item-${id}`);
    if (item) {
        const itemsCount = document.querySelectorAll('.item-block').length;
        if (itemsCount <= 1) {
            alert('Должно быть хотя бы одно направление!');
            return;
        }
        item.remove();
        renumberItems();
    }
}

function renumberItems() {
    const items = document.querySelectorAll('.item-block');
    items.forEach((item, index) => {
        const numberSpan = item.querySelector('.item-number');
        if (numberSpan) {
            numberSpan.textContent = `Направление #${index + 1}`;
        }
    });
}
</script>
@endsection
