<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;
use App\Models\Applicant;
use App\Enums\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\AiMatchingService;

class ApplicationController extends Controller
{
    /**
     * Store a newly created application.
     */
    public function store(Request $request, Vacancy $vacancy)
    {
        // Проверяем, что вакансия опубликована
        if ($vacancy->status !== 'published') {
            return redirect()->route('vacancies.public')
                ->with('error', 'Эта вакансия недоступна для откликов.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // 10MB max
            'notes' => 'nullable|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            // Проверяем, не подавал ли уже этот соискатель заявку на эту вакансию
            $existingApplication = Application::where('email', $request->email)
                ->where('vacancy_id', $vacancy->id)
                ->first();

            if ($existingApplication) {
                return redirect()->back()
                    ->with('error', 'Вы уже подавали заявку на эту вакансию.')
                    ->withInput();
            }

            // Обработка загрузки резюме
            $resumePath = null;
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes', 'public');
            }

            // Создаем заявку
            $application = Application::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'vacancy_id' => $vacancy->id,
                'status' => ApplicationStatus::NEW->value,
                'notes' => $request->notes,
                'resume_path' => $resumePath,
            ]);

            // Пытаемся вычислить процент соответствия через AI (не критично)
            try {
                $ai = new AiMatchingService();
                $resumeFile = $request->file('resume');
                $absolutePath = $resumeFile ? $resumeFile->getRealPath() : ($application->resume_path ? storage_path('app/public/' . $application->resume_path) : null);
                $originalName = $resumeFile ? $resumeFile->getClientOriginalName() : ($resumeFile ? $resumeFile->getClientOriginalName() : null);
                // Выбираем текст для AI: приоритет ai_prompt, затем requirements, затем description
                $vacancyPrompt = $vacancy->ai_prompt ?: null;
                if (!$vacancyPrompt) {
                    $vacancyPrompt = $vacancy->requirements ? implode("\n", (array)$vacancy->requirements) : $vacancy->description;
                }
                $percent = $ai->analyzeFromPath($absolutePath, $originalName, (string) $vacancyPrompt);
                if ($percent !== null) {
                    $application->ai_procent = $percent;
                    $application->save();
                }
            } catch (\Throwable $e) {
                // ignore AI errors
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Произошла ошибка при отправке заявки. Попробуйте еще раз.')
                ->withInput();
        }
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application)
    {
        // Проверяем права доступа
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            // Админ может видеть все заявки
        } elseif ($user->isHr() && $user->company) {
            // HR может видеть только заявки на вакансии своей компании
            if ($application->vacancy->company_id !== $user->company->id) {
                abort(403, 'У вас нет прав для просмотра этой заявки.');
            }
        } else {
            abort(403, 'Доступ запрещен.');
        }

        // Автоматически обновляем статус с 'new' на 'reviewed' при первом просмотре
        if ($application->status === ApplicationStatus::NEW->value && $user->isHr()) {
            $application->update([
                'status' => ApplicationStatus::REVIEWED->value,
                'processed_by' => $user->id,
                'processed_at' => now(),
            ]);
        }

        $application->load(['vacancy', 'processor', 'jobOffer']);

        return view('hr.application.show', compact('application'));
    }

    /**
     * Update the specified application.
     */
    public function update(Request $request, Application $application)
    {
        $user = Auth::user();
        
        // Проверяем права доступа
        if (!$user->isAdmin() && !($user->isHr() && $user->company && $application->vacancy->company_id === $user->company->id)) {
            abort(403, 'У вас нет прав для изменения этой заявки.');
        }

        $request->validate([
            'status' => 'required|in:new,reviewed,accepted,rejected,archived',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $application->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'processed_by' => $user->id,
                'processed_at' => now(),
            ]);

            return redirect()->back()
                ->with('success', 'Статус заявки обновлен.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Произошла ошибка при обновлении заявки.');
        }
    }

    /**
     * Update application status (for HR).
     */
    public function updateStatus(Request $request, Application $application)
    {
        $user = Auth::user();
        
        // Проверяем права доступа
        if (!$user->isAdmin() && !($user->isHr() && $user->company && $application->vacancy->company_id === $user->company->id)) {
            abort(403, 'У вас нет прав для изменения этой заявки.');
        }

        $request->validate([
            'status' => 'required|in:new,reviewed,accepted,rejected,archived',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Если отклонение без указания причины, используем стандартный текст
        $notes = $request->notes;
        if ($request->status === 'rejected' && empty($notes)) {
            $notes = 'К сожалению, мы не можем предложить вам данную вакансию в настоящий момент. Спасибо за интерес к нашей компании!';
        }

        try {
            $application->update([
                'status' => $request->status,
                'notes' => $notes,
                'processed_by' => $user->id,
                'processed_at' => now(),
            ]);

            $statusMessages = [
                'accepted' => 'Заявка одобрена и кандидат приглашен.',
                'rejected' => 'Заявка отклонена.',
                'archived' => 'Заявка перемещена в архив.',
            ];

            $message = $statusMessages[$request->status] ?? 'Статус заявки обновлен.';

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Произошла ошибка при обновлении заявки.');
        }
    }

    /**
     * Download resume file.
     */
    public function downloadResume(Application $application)
    {
        $user = Auth::user();
        
        // Проверяем права доступа
        if ($user->isAdmin()) {
            // Админ может скачивать все резюме
        } elseif ($user->isHr() && $user->company) {
            // HR может скачивать резюме только по заявкам на вакансии своей компании
            // или из банка резюме, если есть доступ
            if ($application->vacancy->company_id !== $user->company->id && !$user->company->hasResumeBankAccess()) {
                abort(403, 'У вас нет прав для скачивания этого резюме.');
            }
        } else {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, есть ли файл резюме
        if (!$application->resume_path) {
            return redirect()->back()
                ->with('error', 'У этой заявки нет прикрепленного резюме.');
        }

        $filePath = storage_path('app/public/' . $application->resume_path);

        // Проверяем, существует ли файл
        if (!file_exists($filePath)) {
            return redirect()->back()
                ->with('error', 'Файл резюме не найден.');
        }

        // Возвращаем файл для скачивания
        return response()->download($filePath, basename($application->resume_path));
    }
}
