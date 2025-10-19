@extends('layouts.app')

@section('title', 'Заявка #' . $internshipRequest->id)

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Заявка на стажировку #{{ $internshipRequest->id }}</h1>
        <div style="display: flex; gap: 10px;">
            @if($internshipRequest->status === 'pending')
                <a href="{{ route('university.requests.edit', $internshipRequest) }}" class="btn btn-warning">
                    <span class="material-icons">edit</span>
                    Редактировать
                </a>
            @endif
            <a href="{{ route('university.requests') }}" class="btn btn-outline">
                <span class="material-icons">arrow_back</span>
                Назад к списку
            </a>
        </div>
    </div>

    <!-- Статус заявки -->
    <div class="content-card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="margin: 0; font-size: 20px;">Статус заявки</h2>
                <p style="margin: 5px 0 0 0; color: #64748b;">
                    Создано: {{ $internshipRequest->created_at->format('d.m.Y H:i') }}
                </p>
            </div>
            <div>
                @if($internshipRequest->status === 'pending')
                    <span class="badge badge-warning" style="font-size: 16px; padding: 8px 16px;">
                        <span class="material-icons" style="font-size: 18px; vertical-align: middle;">schedule</span>
                        На рассмотрении
                    </span>
                @elseif($internshipRequest->status === 'approved')
                    <span class="badge badge-success" style="font-size: 16px; padding: 8px 16px;">
                        <span class="material-icons" style="font-size: 18px; vertical-align: middle;">check_circle</span>
                        Одобрено
                    </span>
                @elseif($internshipRequest->status === 'rejected')
                    <span class="badge badge-danger" style="font-size: 16px; padding: 8px 16px;">
                        <span class="material-icons" style="font-size: 18px; vertical-align: middle;">cancel</span>
                        Отклонено
                    </span>
                @endif
            </div>
        </div>

        @if($internshipRequest->status === 'rejected' && $internshipRequest->rejection_reason)
            <div style="margin-top: 20px; padding: 15px; background: #fee2e2; border-left: 4px solid #ef4444; border-radius: 8px;">
                <strong style="color: #991b1b;">Причина отклонения:</strong>
                <p style="margin: 5px 0 0 0; color: #7f1d1d;">{{ $internshipRequest->rejection_reason }}</p>
            </div>
        @endif

        @if($internshipRequest->processed_at)
            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                <p style="margin: 0; color: #64748b;">
                    <strong>Обработано:</strong> {{ $internshipRequest->processed_at->format('d.m.Y H:i') }}
                    @if($internshipRequest->processor)
                        пользователем <strong>{{ $internshipRequest->processor->name }}</strong>
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- Основная информация -->
    <div class="content-card" style="margin-bottom: 20px;">
        <h2 class="card-title">Основная информация</h2>
        
        <div class="info-grid">
            <div class="info-item">
                <label>Учебное заведение</label>
                <p>{{ $internshipRequest->university_name }}</p>
            </div>
            <div class="info-item">
                <label>Компания</label>
                <p><strong>{{ $internshipRequest->company->name }}</strong></p>
            </div>
            <div class="info-item">
                <label>Контактное лицо</label>
                <p>{{ $internshipRequest->contact_person }}</p>
            </div>
            <div class="info-item">
                <label>Телефон</label>
                <p>{{ $internshipRequest->phone }}</p>
            </div>
            <div class="info-item">
                <label>Email</label>
                <p>{{ $internshipRequest->email }}</p>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="stats-grid" style="margin-bottom: 20px;">
        <div class="stat-card">
            <span class="material-icons" style="color: #3b82f6;">school</span>
            <div class="stat-info">
                <h3>{{ $internshipRequest->items->count() }}</h3>
                <p>Направлений</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons" style="color: #8b5cf6;">groups</span>
            <div class="stat-info">
                <h3>{{ $internshipRequest->total_planned_students }}</h3>
                <p>Студентов (план)</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons" style="color: #10b981;">check_circle_outline</span>
            <div class="stat-info">
                <h3>{{ $internshipRequest->total_actual_students > 0 ? $internshipRequest->total_actual_students : '—' }}</h3>
                <p>Студентов (факт)</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="material-icons" style="color: #f59e0b;">analytics</span>
            <div class="stat-info">
                <h3>{{ $internshipRequest->total_actual_students > 0 ? $internshipRequest->conversion_rate . '%' : '—' }}</h3>
                <p>Конверсия</p>
            </div>
        </div>
    </div>

    <!-- Направления обучения -->
    <div class="content-card">
        <h2 class="card-title">Направления обучения</h2>
        
        @foreach($internshipRequest->items as $item)
            <div class="item-detail-card">
                <div class="item-header">
                    <h3>{{ $item->specialization->name }}</h3>
                    @if($item->hasActualCount())
                        <span class="badge badge-conversion" 
                              style="background-color: {{ $item->conversion_rate >= 80 ? '#10b981' : ($item->conversion_rate >= 50 ? '#f59e0b' : '#ef4444') }}">
                            Конверсия: {{ $item->conversion_rate }}%
                        </span>
                    @endif
                </div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <label>Курс</label>
                        <p>{{ $item->course }}</p>
                    </div>
                    <div class="info-item">
                        <label>Период практики</label>
                        <p>{{ $item->start_date->format('d.m.Y') }} — {{ $item->end_date->format('d.m.Y') }}</p>
                    </div>
                    <div class="info-item">
                        <label>Длительность</label>
                        <p>{{ $item->getDurationInDays() }} дней</p>
                    </div>
                    <div class="info-item">
                        <label>Запланировано студентов</label>
                        <p><strong>{{ $item->students_planned }}</strong></p>
                    </div>
                    @if($item->hasActualCount())
                        <div class="info-item">
                            <label>Фактически пришло</label>
                            <p><strong style="color: #10b981;">{{ $item->students_actual }}</strong></p>
                        </div>
                    @endif
                </div>

                @if($item->hasReservation())
                    <div class="reservation-info">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                            <span class="material-icons" style="color: #3b82f6;">bookmark</span>
                            <strong>Бронь компании</strong>
                        </div>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Компания</label>
                                <p>{{ $item->reserved_company_name }}</p>
                            </div>
                            <div class="info-item">
                                <label>Количество студентов</label>
                                <p>{{ $item->reserved_students_count }}</p>
                            </div>
                            @if($item->reserved_contact_person)
                                <div class="info-item">
                                    <label>Контактное лицо</label>
                                    <p>{{ $item->reserved_contact_person }}</p>
                                </div>
                            @endif
                            @if($item->reserved_contact_phone)
                                <div class="info-item">
                                    <label>Телефон</label>
                                    <p>{{ $item->reserved_contact_phone }}</p>
                                </div>
                            @endif
                            @if($item->reserved_contact_email)
                                <div class="info-item">
                                    <label>Email</label>
                                    <p>{{ $item->reserved_contact_email }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<style>
.card-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #1e293b;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: #64748b;
    margin-bottom: 4px;
}

.info-item p {
    margin: 0;
    font-size: 15px;
    color: #1e293b;
}

.item-detail-card {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
}

.item-detail-card:last-child {
    margin-bottom: 0;
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
}

.item-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}

.reservation-info {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px dashed #cbd5e1;
}

.badge-conversion {
    padding: 6px 14px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 14px;
}
</style>
@endsection

