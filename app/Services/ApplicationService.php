<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Vacancy;
use App\Enums\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationService
{
    /**
     * Get filtered applications for HR.
     */
    public function getFilteredApplicationsForHr(Request $request, int $companyId)
    {
        $query = Application::whereHas('vacancy', function($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })->with(['vacancy']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('vacancy_id') && $request->vacancy_id !== '') {
            $query->where('vacancy_id', $request->vacancy_id);
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Update application status.
     */
    public function updateApplicationStatus(Application $application, string $status, ?string $notes = null): void
    {
        $application->update([
            'status' => $status,
            'notes' => $notes,
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($application)
            ->log('Обновлен статус заявки: ' . $application->full_name . ' - ' . $status);
    }
}
