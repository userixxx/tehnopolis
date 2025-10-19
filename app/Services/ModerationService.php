<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Vacancy;
use App\Enums\CompanyStatus;
use App\Enums\VacancyStatus;
use Illuminate\Support\Facades\Auth;

class ModerationService
{
    /**
     * Approve company.
     */
    public function approveCompany(Company $company): void
    {
        $company->update(['status' => CompanyStatus::APPROVED->value]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($company)
            ->log('Одобрена компания: ' . $company->name);
    }

    /**
     * Reject company.
     */
    public function rejectCompany(Company $company, string $rejectionReason): void
    {
        $company->update([
            'status' => CompanyStatus::REJECTED->value,
            'rejection_reason' => $rejectionReason
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($company)
            ->log('Отклонена компания: ' . $company->name . '. Причина: ' . $rejectionReason);
    }

    /**
     * Suspend company.
     */
    public function suspendCompany(Company $company, string $suspensionReason): void
    {
        $company->update([
            'status' => CompanyStatus::SUSPENDED->value,
            'suspension_reason' => $suspensionReason
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($company)
            ->log('Заблокирована компания: ' . $company->name . '. Причина: ' . $suspensionReason);
    }

    /**
     * Approve vacancy.
     */
    public function approveVacancy(Vacancy $vacancy): void
    {
        $vacancy->update(['status' => VacancyStatus::PUBLISHED->value]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($vacancy)
            ->log('Одобрена вакансия: ' . $vacancy->title);
    }

    /**
     * Reject vacancy.
     */
    public function rejectVacancy(Vacancy $vacancy, string $rejectionReason): void
    {
        $vacancy->update([
            'status' => VacancyStatus::REJECTED->value,
            'rejection_reason' => $rejectionReason
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($vacancy)
            ->log('Отклонена вакансия: ' . $vacancy->title . '. Причина: ' . $rejectionReason);
    }
}
