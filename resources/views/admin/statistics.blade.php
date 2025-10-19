@extends('layouts.app')

@section('title', 'Статистика платформы - ТЕХНОПОЛИС')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/hr.css') }}">
@endpush

@section('content')
<!-- Заголовок -->
<div class="page-header">
    <div class="page-header-content">
        <div class="page-header-icon">
            <span class="material-icons">analytics</span>
        </div>
        <div class="page-header-text">
            <h1 class="page-header-title">Статистика платформы</h1>
            <p class="page-header-subtitle">Ключевые бизнес-метрики и аналитика</p>
        </div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline" style="color: white;">
            <span class="material-icons">arrow_back</span>
            Назад к дашборду
        </a>
    </div>
</div>

<!-- График откликов за 30 дней -->
<div class="hr-content-card" style="margin: 24px;">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">show_chart</span>
            Динамика откликов за 30 дней
        </h3>
    </div>
    <div class="hr-content-card-body">
        <canvas id="applicationsChart" style="max-height: 400px;"></canvas>
    </div>
</div>

<!-- Общая статистика AI по откликам -->
<div class="hr-content-card" style="margin: 24px;">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">smart_toy</span>
            AI статистика по откликам
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="stats-grid-4">
            <div class="stat-item-box">
                <div class="stat-icon-box stat-total">
                    <span class="material-icons">description</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $aiStats['total_applications'] }}</div>
                    <div class="stat-label-box">Всего откликов</div>
                </div>
            </div>

            <div class="stat-item-box">
                <div class="stat-icon-box stat-accepted">
                    <span class="material-icons">median</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $aiStats['median_ai_percent'] !== null ? $aiStats['median_ai_percent'] . '%' : '—' }}</div>
                    <div class="stat-label-box">Медианный AI %</div>
                </div>
            </div>
        </div>
    </div>
    </div>

<!-- Статистика офферов -->
<div class="hr-content-card" style="margin: 24px;">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">mail</span>
            Статистика офферов
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="stats-grid-4">
            <div class="stat-item-box">
                <div class="stat-icon-box stat-total">
                    <span class="material-icons">mail</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $offerStats['total'] }}</div>
                    <div class="stat-label-box">Всего офферов</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box stat-sent">
                    <span class="material-icons">send</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $offerStats['sent'] }}</div>
                    <div class="stat-label-box">Отправлено</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box stat-accepted">
                    <span class="material-icons">check_circle</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $offerStats['accepted'] }}</div>
                    <div class="stat-label-box">Принято</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box stat-rejected">
                    <span class="material-icons">cancel</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $offerStats['rejected'] }}</div>
                    <div class="stat-label-box">Отклонено</div>
                </div>
            </div>
        </div>
        
        @if($avgOfferSalary)
        <div class="avg-salary-card">
            <div class="avg-salary-icon">
                <span class="material-icons">attach_money</span>
            </div>
            <div class="avg-salary-content">
                <div class="avg-salary-label">Средняя зарплата в офферах</div>
                <div class="avg-salary-value">{{ number_format($avgOfferSalary, 0, ',', ' ') }} ₽</div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Топ компаний и вакансий -->
<div class="hr-content-grid">
    <!-- Топ компаний по откликам -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">business</span>
                Топ 10 компаний по откликам
            </h3>
        </div>
        <div class="hr-content-card-body">
            @if($topCompaniesByApplications->count() > 0)
                <div class="top-list">
                    @foreach($topCompaniesByApplications as $index => $company)
                        <div class="top-item">
                            <div class="top-rank">{{ $index + 1 }}</div>
                            <div class="top-info">
                                <div class="top-name">{{ $company->name }}</div>
                                <div class="top-meta">{{ $company->applications_count }} откликов</div>
                            </div>
                            <div class="top-badge">
                                <span class="badge badge-info">{{ $company->applications_count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">Нет данных</div>
            @endif
        </div>
    </div>

    <!-- Топ вакансий по откликам -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">work</span>
                Топ 10 вакансий по откликам
            </h3>
        </div>
        <div class="hr-content-card-body">
            @if($topVacanciesByApplications->count() > 0)
                <div class="top-list">
                    @foreach($topVacanciesByApplications as $index => $vacancy)
                        <div class="top-item">
                            <div class="top-rank">{{ $index + 1 }}</div>
                            <div class="top-info">
                                <div class="top-name">{{ Str::limit($vacancy->title, 40) }}</div>
                                <div class="top-meta">{{ $vacancy->company->name }}</div>
                            </div>
                            <div class="top-badge">
                                <span class="badge badge-success">{{ $vacancy->applications_count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">Нет данных</div>
            @endif
        </div>
    </div>
</div>

<!-- Средняя ЗП и конверсия -->
<div class="hr-content-grid">
    <!-- Средняя зарплата по компаниям -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">attach_money</span>
                Топ 10 компаний по средней ЗП
            </h3>
        </div>
        <div class="hr-content-card-body">
            @if($averageSalaryByCompany->count() > 0)
                <div class="top-list">
                    @foreach($averageSalaryByCompany as $index => $item)
                        <div class="top-item">
                            <div class="top-rank">{{ $index + 1 }}</div>
                            <div class="top-info">
                                <div class="top-name">{{ $item->company->name }}</div>
                                <div class="top-meta">Средняя ЗП</div>
                            </div>
                            <div class="top-badge">
                                <span class="badge badge-warning">{{ number_format($item->avg_salary, 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">Нет данных по зарплатам</div>
            @endif
        </div>
    </div>

    <!-- Конверсия откликов по компаниям -->
    <div class="hr-content-card">
        <div class="hr-content-card-header">
            <h3 class="hr-content-card-title">
                <span class="material-icons">trending_up</span>
                Топ 10 компаний по конверсии
            </h3>
        </div>
        <div class="hr-content-card-body">
            @if($conversionByCompany->count() > 0)
                <div class="top-list">
                    @foreach($conversionByCompany as $index => $company)
                        @php
                            $conversion = $company->total_applications > 0 
                                ? ($company->accepted_applications / $company->total_applications) * 100 
                                : 0;
                        @endphp
                        <div class="top-item">
                            <div class="top-rank">{{ $index + 1 }}</div>
                            <div class="top-info">
                                <div class="top-name">{{ $company->name }}</div>
                                <div class="top-meta">{{ $company->accepted_applications }} / {{ $company->total_applications }} приняты</div>
                            </div>
                            <div class="top-badge">
                                <span class="badge badge-success">{{ number_format($conversion, 1) }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">Нет данных</div>
            @endif
        </div>
    </div>
</div>

<!-- Статистика по специализациям -->
<div class="hr-content-card">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">category</span>
            Популярность специализаций
        </h3>
    </div>
    <div class="hr-content-card-body">
        @if($applicationsBySpecialization->count() > 0)
            <div class="specializations-grid">
                @foreach($applicationsBySpecialization as $item)
                    <div class="specialization-card">
                        <div class="specialization-header">
                            <h4 class="specialization-name">{{ $item->specialization->name }}</h4>
                        </div>
                        <div class="specialization-stats">
                            <div class="specialization-stat">
                                <div class="specialization-stat-icon">
                                    <span class="material-icons">work</span>
                                </div>
                                <div class="specialization-stat-content">
                                    <div class="specialization-stat-number">{{ $item->vacancies_count }}</div>
                                    <div class="specialization-stat-label">Вакансий</div>
                                </div>
                            </div>
                            <div class="specialization-stat">
                                <div class="specialization-stat-icon">
                                    <span class="material-icons">people</span>
                                </div>
                                <div class="specialization-stat-content">
                                    <div class="specialization-stat-number">{{ $item->applications_count }}</div>
                                    <div class="specialization-stat-label">Откликов</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state-small">Нет данных</div>
        @endif
    </div>
</div>

<!-- Отслеживание перемещения сотрудников между компаниями ОЭЗ -->
<div class="hr-content-card mt-4">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">transfer_within_a_station</span>
            Перемещение сотрудников между компаниями ОЭЗ
        </h3>
    </div>
    <div class="hr-content-card-body">
        <div class="stats-grid-4 mb-4">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <span class="material-icons">people</span>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $employeeMovements['total_employees'] }}</div>
                    <div class="stat-label">Всего сотрудников</div>
                </div>
            </div>
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <span class="material-icons">swap_horiz</span>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $employeeMovements['moved_employees'] }}</div>
                    <div class="stat-label">Перешли между компаниями</div>
                </div>
            </div>
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <span class="material-icons">trending_up</span>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ $employeeMovements['retention_rate'] }}%</div>
                    <div class="stat-label">Retention Rate</div>
                </div>
            </div>
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <span class="material-icons">group_work</span>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ count($currentEmployees) }}</div>
                    <div class="stat-label">Активных компаний</div>
                </div>
            </div>
        </div>

        <!-- Топ компаний по притоку/оттоку -->
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
            <div>
                <h4 style="margin-bottom: 16px; color: #16a34a;">
                    <span class="material-icons" style="vertical-align: middle;">trending_up</span>
                    Топ по притоку сотрудников
                </h4>
                @if(count($employeeMovements['top_incoming_companies']) > 0)
                    <div class="top-list">
                        @php $rank = 1; @endphp
                        @foreach($employeeMovements['top_incoming_companies'] as $company => $count)
                            <div class="top-item">
                                <div class="top-rank">{{ $rank++ }}</div>
                                <div class="top-info">
                                    <div class="top-name">{{ $company }}</div>
                                </div>
                                <div class="top-badge">
                                    <span class="badge badge-success">+{{ $count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state-small">Нет данных</div>
                @endif
            </div>

            <div>
                <h4 style="margin-bottom: 16px; color: #dc2626;">
                    <span class="material-icons" style="vertical-align: middle;">trending_down</span>
                    Топ по оттоку сотрудников
                </h4>
                @if(count($employeeMovements['top_outgoing_companies']) > 0)
                    <div class="top-list">
                        @php $rank = 1; @endphp
                        @foreach($employeeMovements['top_outgoing_companies'] as $company => $count)
                            <div class="top-item">
                                <div class="top-rank">{{ $rank++ }}</div>
                                <div class="top-info">
                                    <div class="top-name">{{ $company }}</div>
                                </div>
                                <div class="top-badge">
                                    <span class="badge badge-warning">-{{ $count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state-small">Нет данных</div>
                @endif
            </div>
        </div>

        <!-- Детальная таблица перемещений -->
        <h4 style="margin: 24px 0 16px 0;">
            <span class="material-icons" style="vertical-align: middle;">history</span>
            История перемещений (последние 20)
        </h4>
        @if(count($detailedMovements) > 0)
            <div style="overflow-x: auto;">
                <table class="movement-table">
                    <thead>
                        <tr>
                            <th>Сотрудник</th>
                            <th>Email</th>
                            <th>Из компании</th>
                            <th>В компанию</th>
                            <th>Изменение позиции</th>
                            <th>Изменение зарплаты</th>
                            <th>Дата перехода</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detailedMovements as $movement)
                            <tr>
                                <td><strong>{{ $movement['employee_name'] }}</strong></td>
                                <td>{{ $movement['email'] }}</td>
                                <td>
                                    <span class="company-badge">{{ $movement['from_company'] }}</span>
                                    <div style="font-size: 12px; color: #6c757d; margin-top: 4px;">
                                        {{ $movement['from_position'] }}
                                    </div>
                                </td>
                                <td>
                                    <span class="company-badge">{{ $movement['to_company'] }}</span>
                                    <div style="font-size: 12px; color: #6c757d; margin-top: 4px;">
                                        {{ $movement['to_position'] }}
                                    </div>
                                </td>
                                <td>
                                    @if($movement['from_position'] === $movement['to_position'])
                                        <span style="color: #6c757d;">Без изменений</span>
                                    @else
                                        {{ $movement['from_position'] }} → {{ $movement['to_position'] }}
                                    @endif
                                </td>
                                <td>
                                    @if($movement['salary_change'])
                                        <span class="{{ $movement['salary_change'] > 0 ? 'salary-positive' : 'salary-negative' }}">
                                            {{ $movement['salary_change'] > 0 ? '+' : '' }}{{ $movement['salary_change'] }}%
                                        </span>
                                    @else
                                        <span style="color: #6c757d;">—</span>
                                    @endif
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($movement['moved_at'])->format('d.m.Y') }}
                                    <div style="font-size: 11px; color: #6c757d; margin-top: 2px;">
                                        {{ $movement['worked_at_previous'] }} мес. на пред. месте
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state-small">
                <span class="material-icons" style="font-size: 48px; opacity: 0.3;">swap_horiz</span>
                <div style="margin-top: 12px;">Пока нет данных о перемещениях сотрудников между компаниями ОЭЗ</div>
            </div>
        @endif
    </div>
</div>

<!-- Статистика конверсии стажировок -->
<div class="hr-content-card" style="margin: 24px;">
    <div class="hr-content-card-header">
        <h3 class="hr-content-card-title">
            <span class="material-icons">school</span>
            Конверсия стажировок (план → факт)
        </h3>
    </div>
    <div class="hr-content-card-body">
        <!-- Общая статистика -->
        <div class="stats-grid-4">
            <div class="stat-item-box">
                <div class="stat-icon-box stat-total">
                    <span class="material-icons">folder_open</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $internshipConversion['total_requests'] }}</div>
                    <div class="stat-label-box">Всего заявок</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box stat-sent">
                    <span class="material-icons">groups</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $internshipConversion['total_planned'] }}</div>
                    <div class="stat-label-box">Запланировано студентов</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box stat-accepted">
                    <span class="material-icons">check_circle_outline</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $internshipConversion['total_actual'] }}</div>
                    <div class="stat-label-box">Фактически пришло</div>
                </div>
            </div>
            
            <div class="stat-item-box">
                <div class="stat-icon-box" style="background-color: {{ $internshipConversion['overall_conversion'] >= 80 ? '#10b981' : ($internshipConversion['overall_conversion'] >= 50 ? '#f59e0b' : '#ef4444') }};">
                    <span class="material-icons">analytics</span>
                </div>
                <div class="stat-content-box">
                    <div class="stat-number-box">{{ $internshipConversion['overall_conversion'] }}%</div>
                    <div class="stat-label-box">Общая конверсия</div>
                </div>
            </div>
        </div>

        <!-- Конверсия по компаниям -->
        @if(count($internshipConversion['by_company']) > 0)
        <div style="margin-top: 30px;">
            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; color: #1e293b;">
                <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">business</span>
                Конверсия по компаниям
            </h4>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 12px; text-align: left; font-size: 13px; font-weight: 600; color: #64748b;">Компания</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Заявок</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">План</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Факт</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Конверсия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($internshipConversion['by_company'], 0, 10) as $companyName => $data)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px; font-weight: 500; color: #1e293b;">{{ $companyName }}</td>
                                <td style="padding: 12px; text-align: center; color: #64748b;">{{ $data['requests'] }}</td>
                                <td style="padding: 12px; text-align: center; color: #64748b;">{{ $data['planned'] }}</td>
                                <td style="padding: 12px; text-align: center; font-weight: 600; color: #10b981;">{{ $data['actual'] }}</td>
                                <td style="padding: 12px; text-align: center;">
                                    <span style="padding: 4px 12px; border-radius: 12px; color: white; font-weight: 600; background-color: {{ $data['conversion'] >= 80 ? '#10b981' : ($data['conversion'] >= 50 ? '#f59e0b' : '#ef4444') }};">
                                        {{ $data['conversion'] }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Конверсия по университетам -->
        @if(count($internshipConversion['by_university']) > 0)
        <div style="margin-top: 30px;">
            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; color: #1e293b;">
                <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">school</span>
                Конверсия по университетам
            </h4>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 12px; text-align: left; font-size: 13px; font-weight: 600; color: #64748b;">Университет</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Заявок</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">План</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Факт</th>
                            <th style="padding: 12px; text-align: center; font-size: 13px; font-weight: 600; color: #64748b;">Конверсия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($internshipConversion['by_university'], 0, 10) as $universityName => $data)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px; font-weight: 500; color: #1e293b;">{{ $universityName }}</td>
                                <td style="padding: 12px; text-align: center; color: #64748b;">{{ $data['requests'] }}</td>
                                <td style="padding: 12px; text-align: center; color: #64748b;">{{ $data['planned'] }}</td>
                                <td style="padding: 12px; text-align: center; font-weight: 600; color: #10b981;">{{ $data['actual'] }}</td>
                                <td style="padding: 12px; text-align: center;">
                                    <span style="padding: 4px 12px; border-radius: 12px; color: white; font-weight: 600; background-color: {{ $data['conversion'] >= 80 ? '#10b981' : ($data['conversion'] >= 50 ? '#f59e0b' : '#ef4444') }};">
                                        {{ $data['conversion'] }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Топ конверсий -->
        @if(count($internshipConversion['top_conversions']) > 0)
        <div style="margin-top: 30px;">
            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; color: #1e293b;">
                <span class="material-icons" style="vertical-align: middle; margin-right: 8px; color: #10b981;">trending_up</span>
                Топ конверсий (лучшие результаты)
            </h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
                @foreach(array_slice($internshipConversion['top_conversions'], 0, 6) as $item)
                    <div style="padding: 15px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; color: white;">
                        <div style="font-size: 24px; font-weight: 700; margin-bottom: 8px;">{{ $item['conversion'] }}%</div>
                        <div style="font-size: 13px; opacity: 0.9; margin-bottom: 4px;">{{ $item['company'] }}</div>
                        <div style="font-size: 12px; opacity: 0.8;">{{ $item['university'] }}</div>
                        <div style="font-size: 12px; opacity: 0.8; margin-top: 8px;">План: {{ $item['planned'] }} → Факт: {{ $item['actual'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // График откликов
    const ctx = document.getElementById('applicationsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: @json($chartData),
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                size: 13,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#2C3E50',
                        bodyColor: '#6c757d',
                        borderColor: '#e9ecef',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: '#f1f3f4'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>

<style>
/* Стили для страницы статистики */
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
}

/* Статистика офферов */
.stats-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 24px;
}

.stat-item-box {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border-left: 4px solid #D00E46;
}

.stat-icon-box {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.stat-icon-box .material-icons {
    font-size: 28px;
}

.stat-icon-box.stat-total {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
}

.stat-icon-box.stat-sent {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.stat-icon-box.stat-accepted {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.stat-icon-box.stat-rejected {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.stat-content-box {
    flex: 1;
}

.stat-number-box {
    font-size: 32px;
    font-weight: 700;
    color: #2C3E50;
    line-height: 1;
}

.stat-label-box {
    font-size: 14px;
    color: #6c757d;
    margin-top: 4px;
}

/* Средняя зарплата в офферах */
.avg-salary-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 24px;
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
    border-radius: 12px;
    border-left: 4px solid #f57c00;
}

.avg-salary-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #f57c00 0%, #ef6c00 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.avg-salary-icon .material-icons {
    font-size: 32px;
}

.avg-salary-content {
    flex: 1;
}

.avg-salary-label {
    font-size: 16px;
    font-weight: 600;
    color: #e65100;
    margin-bottom: 8px;
}

.avg-salary-value {
    font-size: 36px;
    font-weight: 700;
    color: #bf360c;
}

/* Топ листы */
.top-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.top-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    transition: all 0.2s ease;
}

.top-item:hover {
    transform: translateX(8px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.top-rank {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 16px;
    flex-shrink: 0;
}

.top-info {
    flex: 1;
}

.top-name {
    font-weight: 600;
    color: #2C3E50;
    font-size: 15px;
    margin-bottom: 4px;
}

.top-meta {
    font-size: 13px;
    color: #6c757d;
}

.top-badge {
    flex-shrink: 0;
}

/* Статистика по специализациям */
.specializations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin: 10px;
}

.specialization-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    padding: 20px;
    border-left: 4px solid #D00E46;
}

.specialization-header {
    margin-bottom: 16px;
}

.specialization-name {
    font-size: 18px;
    font-weight: 600;
    color: #2C3E50;
    margin: 0;
}

.specialization-stats {
    display: flex;
    gap: 16px;
}

.specialization-stat {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: white;
    border-radius: 8px;
}

.specialization-stat-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #D00E46 0%, #8B0000 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.specialization-stat-icon .material-icons {
    font-size: 20px;
}

.specialization-stat-content {
    flex: 1;
}

.specialization-stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #2C3E50;
    line-height: 1;
}

.specialization-stat-label {
    font-size: 12px;
    color: #6c757d;
    margin-top: 2px;
}

/* Пустое состояние */
.empty-state-small {
    text-align: center;
    padding: 40px 24px;
    color: #6c757d;
    font-size: 14px;
}

/* Бейджи */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-info {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border: 1px solid #90caf9;
}

.badge-success {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    color: #16a34a;
    border: 1px solid #bbf7d0;
}

.badge-warning {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 100%);
    color: #f57c00;
    border: 1px solid #ffb74d;
}

/* Адаптивность */
@media (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .page-header-actions {
        width: 100%;
    }
    
    .page-header-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .stats-grid-4 {
        grid-template-columns: 1fr;
    }
    
    .specializations-grid {
        grid-template-columns: 1fr;
    }
    
    .top-item {
        flex-wrap: wrap;
    }
}

.movement-table {
    width: 100%;
    border-collapse: collapse;
}

.movement-table th,
.movement-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid var(--lightGray);
}

.movement-table th {
    background: var(--grayBg);
    font-weight: 600;
    color: var(--textColor);
}

.movement-table tbody tr:hover {
    background: var(--lightRose);
}

.salary-positive {
    color: #16a34a;
}

.salary-negative {
    color: #dc2626;
}

.company-badge {
    display: inline-block;
    padding: 4px 12px;
    background: var(--lightRose);
    border-radius: 12px;
    font-size: 13px;
}
</style>
@endpush
@endsection
