<?php

namespace App\Services;

use App\Models\InternshipApplication;
use App\Models\Vacancy;
use App\Enums\VacancyStatus;
use App\Enums\EmploymentType;
use App\Enums\InternshipStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InternshipService
{
    /**
     * Create new internship application.
     */
    public function createInternshipApplication(array $data, int $userId): InternshipApplication
    {
        // Проверяем, что вакансия доступна для стажировки
        $vacancy = Vacancy::findOrFail($data['vacancy_id']);
        if ($vacancy->status !== VacancyStatus::PUBLISHED->value || $vacancy->employment_type !== EmploymentType::INTERNSHIP->value) {
            throw new \Exception('Выбранная вакансия недоступна для стажировки.');
        }

        // Загрузка файла резюме
        $resumePath = $data['resume_file']->store('resumes', 'public');

        $internship = InternshipApplication::create([
            'vacancy_id' => $data['vacancy_id'],
            'university_representative_id' => $userId,
            'student_name' => $data['student_name'],
            'student_email' => $data['student_email'],
            'student_phone' => $data['student_phone'],
            'student_course' => $data['student_course'],
            'student_specialization' => $data['student_specialization'],
            'university_name' => $data['university_name'],
            'motivation_letter' => $data['motivation_letter'],
            'resume_file_path' => $resumePath,
            'status' => InternshipStatus::PENDING->value,
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($internship)
            ->log('Создана заявка на стажировку: ' . $internship->student_name . ' для вакансии ' . $vacancy->title);

        return $internship;
    }

    /**
     * Update internship application.
     */
    public function updateInternshipApplication(InternshipApplication $internship, array $data): InternshipApplication
    {
        // Можно редактировать только если статус pending
        if ($internship->status !== InternshipStatus::PENDING->value) {
            throw new \Exception('Заявку можно редактировать только в статусе "На рассмотрении".');
        }

        // Проверяем, что вакансия доступна для стажировки
        $vacancy = Vacancy::findOrFail($data['vacancy_id']);
        if ($vacancy->status !== VacancyStatus::PUBLISHED->value || $vacancy->employment_type !== EmploymentType::INTERNSHIP->value) {
            throw new \Exception('Выбранная вакансия недоступна для стажировки.');
        }

        $updateData = [
            'vacancy_id' => $data['vacancy_id'],
            'student_name' => $data['student_name'],
            'student_email' => $data['student_email'],
            'student_phone' => $data['student_phone'],
            'student_course' => $data['student_course'],
            'student_specialization' => $data['student_specialization'],
            'university_name' => $data['university_name'],
            'motivation_letter' => $data['motivation_letter'],
        ];

        // Обновляем файл резюме, если загружен новый
        if (isset($data['resume_file'])) {
            // Удаляем старый файл
            if ($internship->resume_file_path) {
                Storage::disk('public')->delete($internship->resume_file_path);
            }
            
            $updateData['resume_file_path'] = $data['resume_file']->store('resumes', 'public');
        }

        $internship->update($updateData);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($internship)
            ->log('Обновлена заявка на стажировку: ' . $internship->student_name);

        return $internship;
    }

    /**
     * Delete internship application.
     */
    public function deleteInternshipApplication(InternshipApplication $internship): void
    {
        // Можно удалять только если статус pending
        if ($internship->status !== InternshipStatus::PENDING->value) {
            throw new \Exception('Заявку можно удалить только в статусе "На рассмотрении".');
        }

        $studentName = $internship->student_name;
        
        // Удаляем файл резюме
        if ($internship->resume_file_path) {
            Storage::disk('public')->delete($internship->resume_file_path);
        }
        
        $internship->delete();

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->log('Удалена заявка на стажировку: ' . $studentName);
    }

    /**
     * Get filtered internships for university user.
     */
    public function getFilteredInternshipsForUser(Request $request, int $userId)
    {
        $query = InternshipApplication::where('university_representative_id', $userId)
            ->with(['vacancy.company', 'vacancy.specialization']);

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
     * Get available internships for application.
     */
    public function getAvailableInternships()
    {
        return Vacancy::where('status', VacancyStatus::PUBLISHED->value)
            ->where('employment_type', EmploymentType::INTERNSHIP->value)
            ->with(['company', 'specialization'])
            ->get();
    }
}
