@extends('layouts.app')

@section('title', 'Стажировки')

@push('styles')
<style>
    /* Technopolis Internship Styles */
    :root {
        --red: #D00E46;
        --orange: #ff6300;
        --textColor: #393649;
        --rose: #f09eb5;
        --brown: #740827;
        --textGray: #929292;
        --lightGray: #c2c0c6;
        --grayBg: #ebebeb;
        --lineHeight: 1.5rem;
        --lightRose: #f7e5ea;
    }

    .vacancy {
        padding: 40px 0;
    }

    .vacancy__container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .vacancy__row-btns {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        border-bottom: 2px solid var(--lightGray);
    }

    .vacancy__vacancy-btn,
    .vacancy__probation-btn {
        padding: 15px 30px;
        font-size: 18px;
        font-weight: 500;
        text-decoration: none;
        color: var(--textGray);
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        top: 2px;
    }

    .vacancy__vacancy-btn.active,
    .vacancy__probation-btn.active {
        color: var(--red);
        border-bottom-color: var(--red);
    }

    .vacancy__vacancy-btn:hover,
    .vacancy__probation-btn:hover {
        color: var(--red);
    }

    .main__divider {
        height: 1px;
        background: var(--lightGray);
        margin: 30px 0;
    }

    .vacancy__platform {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .vacancy__platform-item {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        color: var(--textColor);
        background: var(--grayBg);
        border-radius: 20px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .vacancy__platform-item.active {
        background: var(--red);
        color: white;
    }

    .vacancy__platform-item:hover {
        background: var(--red);
        color: white;
    }

    .vacancies__tag {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 40px;
    }

    .vacancies__tag-item {
        padding: 8px 18px;
        font-size: 13px;
        text-decoration: none;
        color: var(--textGray);
        background: white;
        border: 1px solid var(--lightGray);
        border-radius: 18px;
        transition: all 0.3s ease;
    }

    .vacancies__tag-item.is-active {
        background: var(--red);
        color: white;
        border-color: var(--red);
    }

    .vacancies__tag-item:hover {
        border-color: var(--red);
        color: var(--red);
    }

    .vacancy__cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .vacancy__card {
        background: white;
        border: 1px solid var(--lightGray);
        border-radius: 12px;
        padding: 25px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .vacancy__card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-3px);
        border-color: var(--red);
    }

    .vacancy__card-block {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .vacancy__card-platform {
        font-size: 12px;
        font-weight: 600;
        color: var(--orange);
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .vacancy__card-platform a {
        color: inherit;
        text-decoration: none;
    }

    .vacancy__card-divider {
        height: 1px;
        background: var(--lightGray);
        margin: 5px 0;
    }

    .vacancy__card-company {
        font-size: 14px;
        color: var(--textGray);
        font-weight: 500;
    }

    .vacancy__card-company a {
        color: inherit;
        text-decoration: none;
    }

    .vacancy__card-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--textColor);
        line-height: 1.4;
        margin: 5px 0;
    }

    .vacancy__card-name a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .vacancy__card-name a:hover {
        color: var(--red);
    }

    .vacancy__card-area {
        font-size: 13px;
        color: var(--textGray);
        display: inline-block;
        padding: 5px 12px;
        background: var(--lightRose);
        border-radius: 12px;
        width: fit-content;
    }

    .vacancy__card-area a {
        color: inherit;
        text-decoration: none;
    }

    .vacancy__card-salary {
        font-size: 16px;
        font-weight: 600;
        color: var(--red);
        margin-top: 8px;
    }

    .vacancy__card-location {
        font-size: 13px;
        color: var(--textGray);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .vacancy__card-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .vacancy__card-badge {
        font-size: 11px;
        padding: 4px 10px;
        background: var(--grayBg);
        border-radius: 10px;
        color: var(--textGray);
    }

    .vacancy__empty {
        text-align: center;
        padding: 60px 20px;
        color: var(--textGray);
    }

    .vacancy__empty-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .vacancy__empty-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--textColor);
    }

    .vacancy__empty-text {
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Pagination */
    .vacancy__pagination {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 40px;
    }

    .vacancy__pagination a,
    .vacancy__pagination span {
        padding: 10px 15px;
        border: 1px solid var(--lightGray);
        border-radius: 8px;
        text-decoration: none;
        color: var(--textColor);
        transition: all 0.3s ease;
    }

    .vacancy__pagination a:hover {
        background: var(--red);
        color: white;
        border-color: var(--red);
    }

    .vacancy__pagination .active span {
        background: var(--red);
        color: white;
        border-color: var(--red);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .vacancy__cards {
            grid-template-columns: 1fr;
        }

        .vacancy__row-btns {
            flex-wrap: wrap;
        }

        .vacancy__platform {
            justify-content: flex-start;
        }
    }
</style>
@endpush

@section('content')
<section class="vacancy" id="internships">
    <div class="vacancy__container">
        <!-- Переключатель: Вакансии / Стажировки -->
        <div class="vacancy__row-btns">
            <a href="{{ route('vacancies.public') }}" class="vacancy__vacancy-btn">
                Вакансии
            </a>
            <a href="{{ route('internships.public') }}" class="vacancy__probation-btn active">
                Стажировки
            </a>
        </div>

        <div class="main__divider"></div>

        <!-- Фильтр по компаниям -->
        <div class="vacancy__platform">
            <a href="{{ route('internships.public', request()->except('company')) }}" class="vacancy__platform-item {{ !request('company') ? 'active' : '' }}">
                ВСЕ
            </a>
            @foreach($companies as $company)
                <a href="{{ route('internships.public', array_merge(request()->except('company'), ['company' => $company->id])) }}" 
                   class="vacancy__platform-item {{ request('company') == $company->id ? 'active' : '' }}">
                    {{ strtoupper($company->name) }}
                </a>
            @endforeach
        </div>

        <!-- Тэги специализаций -->
        <div class="vacancies__tag">
            <a href="{{ route('internships.public', request()->except('spec_tag')) }}" class="vacancies__tag-item {{ !request('spec_tag') ? 'is-active' : '' }}">
                Все
            </a>
            @foreach($specializations as $specialization)
                <a href="{{ route('internships.public', array_merge(request()->except('spec_tag'), ['spec_tag' => $specialization->id])) }}" 
                   class="vacancies__tag-item {{ request('spec_tag') == $specialization->id ? 'is-active' : '' }}">
                    {{ $specialization->name }}
                </a>
            @endforeach
        </div>

        <!-- Карточки стажировок -->
        @if($internships->count() > 0)
            <div class="vacancy__cards">
                @foreach($internships as $internship)
                    <a href="{{ route('internships.show', $internship) }}" class="vacancy__card">
                        <div class="vacancy__card-block">
                            <div class="vacancy__card-platform">
                                {{ $internship->location }}
                            </div>
                            <div class="vacancy__card-divider"></div>
                            <div class="vacancy__card-company">
                                {{ $internship->company?->name ?? 'Компания не указана' }}
                            </div>
                            <div class="vacancy__card-name">
                                {{ $internship->title }}
                            </div>
                            <div class="vacancy__card-area">
                                {{ $internship->specialization->name }}
                            </div>
                            
                            @if($internship->stipend)
                                <div class="vacancy__card-salary">
                                    {{ number_format($internship->stipend, 0, ',', ' ') }} ₽/мес.
                                </div>
                            @endif

                            <div class="vacancy__card-meta">
                                @if($internship->duration_months)
                                    <span class="vacancy__card-badge">
                                        {{ $internship->duration_months }} мес.
                                    </span>
                                @endif
                                @if($internship->is_remote)
                                    <span class="vacancy__card-badge" style="background: var(--lightRose); color: var(--red);">
                                        Удаленно
                                    </span>
                                @endif
                            </div>

                            <div class="vacancy__card-location">
                                <span class="material-icons" style="font-size: 16px;">schedule</span>
                                {{ $internship->created_at->format('d.m.Y') }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Пагинация -->
            @if($internships->hasPages())
                <div class="vacancy__pagination">
                    {{ $internships->links() }}
                </div>
            @endif
        @else
            <div class="vacancy__empty">
                <div class="vacancy__empty-icon">
                    <span class="material-icons" style="font-size: inherit;">school</span>
                </div>
                <div class="vacancy__empty-title">
                    Стажировки не найдены
                </div>
                <div class="vacancy__empty-text">
                    По вашему запросу стажировки не найдены. Попробуйте изменить параметры поиска или сбросить фильтры.
                </div>
                <a href="{{ route('internships.public') }}" class="filter__btn filter__btn--primary">
                    <span class="material-icons">refresh</span>
                    Показать все стажировки
                </a>
            </div>
        @endif
    </div>
</section>
@endsection