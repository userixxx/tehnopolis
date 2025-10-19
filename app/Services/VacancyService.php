<?php

namespace App\Services;

use App\Models\Vacancy;
use App\Models\Specialization;
use App\Enums\VacancyStatus;
use App\Enums\EmploymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VacancyService
{
    /**
     * Create new vacancy.
     */
    public function createVacancy(array $data, int $companyId): Vacancy
    {
        // Получаем platform_id из компании
        $company = \App\Models\Company::findOrFail($companyId);
        
        $vacancy = Vacancy::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'responsibilities' => $data['responsibilities'],
            'ai_prompt' => $data['ai_prompt'] ?? null,
            'company_id' => $companyId,
            'platform_id' => $company->platform_id,
            'specialization_id' => $data['specialization_id'],
            'salary_min' => $data['salary_min'] ?? null,
            'salary_max' => $data['salary_max'] ?? null,
            'employment_type' => $data['employment_type'],
            'experience_level' => $data['experience_level'],
            'location' => $data['location'],
            'is_remote' => $data['is_remote'] ?? false,
            'status' => VacancyStatus::PENDING->value, // Требует модерации
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($vacancy)
            ->log('Создана вакансия: ' . $vacancy->title);

        return $vacancy;
    }

    /**
     * Update vacancy.
     */
    public function updateVacancy(Vacancy $vacancy, array $data): Vacancy
    {
        $vacancy->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'responsibilities' => $data['responsibilities'],
            'ai_prompt' => $data['ai_prompt'] ?? $vacancy->ai_prompt,
            'specialization_id' => $data['specialization_id'],
            'salary_min' => $data['salary_min'] ?? null,
            'salary_max' => $data['salary_max'] ?? null,
            'employment_type' => $data['employment_type'],
            'experience_level' => $data['experience_level'],
            'location' => $data['location'],
            'is_remote' => $data['is_remote'] ?? false,
            'status' => VacancyStatus::PENDING->value, // При изменении снова требует модерации
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($vacancy)
            ->log('Обновлена вакансия: ' . $vacancy->title);

        return $vacancy;
    }

    /**
     * Delete vacancy.
     */
    public function deleteVacancy(Vacancy $vacancy): void
    {
        $title = $vacancy->title;
        $vacancy->delete();

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->log('Удалена вакансия: ' . $title);
    }

    /**
     * Get filtered vacancies for admin.
     */
    public function getFilteredVacanciesForAdmin(Request $request)
    {
        $query = Vacancy::with(['company', 'specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('specialization_id') && $request->specialization_id !== '') {
            $query->where('specialization_id', $request->specialization_id);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get filtered vacancies for HR.
     */
    public function getFilteredVacanciesForHr(Request $request, int $companyId)
    {
        $query = Vacancy::where('company_id', $companyId)->with(['specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('specialization_id') && $request->specialization_id !== '') {
            $query->where('specialization_id', $request->specialization_id);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get filtered public vacancies.
     */
    public function getFilteredPublicVacancies(Request $request)
    {
        $query = Vacancy::where('status', VacancyStatus::PUBLISHED->value)
            ->with(['company', 'specialization']);

        // Фильтрация
        if ($request->has('spec_tag') && $request->spec_tag !== '') {
            $query->where('specialization_id', $request->spec_tag);
        }

        if ($request->has('platform') && $request->platform !== '') {
            $query->whereHas('company', function($q) use ($request) {
                $q->where('platform_id', $request->platform);
            });
        }

        if ($request->has('employment_type') && $request->employment_type !== '') {
            $query->where('employment_type', $request->employment_type);
        }

        if ($request->has('experience_level') && $request->experience_level !== '') {
            $query->where('experience_level', $request->experience_level);
        }

        if ($request->has('is_remote') && $request->is_remote !== '') {
            $query->where('is_remote', $request->boolean('is_remote'));
        }

        if ($request->has('salary_min') && $request->salary_min !== '') {
            $query->where(function($q) use ($request) {
                $q->where('salary_max', '>=', $request->salary_min)
                  ->orWhere(function($q2) use ($request) {
                      $q2->whereNull('salary_max')
                         ->where('salary_min', '>=', $request->salary_min);
                  });
            });
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('company', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(12);
    }

    /**
     * Get public vacancy with relations.
     */
    public function getPublicVacancy(Vacancy $vacancy)
    {
        return Vacancy::where('id', $vacancy->id)
            ->where('status', VacancyStatus::PUBLISHED->value)
            ->with(['company', 'specialization', 'platform'])
            ->firstOrFail();
    }

    /**
     * Get similar vacancies.
     */
    public function getSimilarVacancies(Vacancy $vacancy, int $limit = 4)
    {
        return Vacancy::where('status', VacancyStatus::PUBLISHED->value)
            ->where('id', '!=', $vacancy->id)
            ->where(function($query) use ($vacancy) {
                $query->where('specialization_id', $vacancy->specialization_id)
                      ->orWhere('company_id', $vacancy->company_id);
            })
            ->with(['company', 'specialization'])
            ->limit($limit)
            ->get();
    }

    /**
     * Get public vacancy statistics.
     */
    public function getPublicVacancyStats(): array
    {
        return [
            'total' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)->count(),
            'by_employment_type' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)
                ->selectRaw('employment_type, count(*) as count')
                ->groupBy('employment_type')
                ->pluck('count', 'employment_type'),
            'by_experience' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)
                ->selectRaw('experience_level, count(*) as count')
                ->groupBy('experience_level')
                ->pluck('count', 'experience_level'),
        ];
    }
}
