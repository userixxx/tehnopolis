<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Application;
use App\Models\Specialization;
use App\Models\JobOffer;
use App\Models\InternshipApplication;
use App\Models\InternshipRequest;
use App\Models\InternshipRequestItem;
use App\Services\StatisticsService;
use App\Services\VacancyService;
use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class HrController extends Controller
{
    public function __construct(
        private StatisticsService $statisticsService,
        private VacancyService $vacancyService,
        private ApplicationService $applicationService
    ) {
        //
    }

    // Middleware будет применен через маршруты

    /**
     * Show HR dashboard.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        $stats = $this->statisticsService->getHrDashboardStats($company->id);
        $recentVacancies = $this->statisticsService->getRecentVacanciesForCompany($company->id);
        $recentApplications = $this->statisticsService->getRecentApplicationsForCompany($company->id);
        $newApplications = $this->statisticsService->getNewApplicationsForCompany($company->id);
        $chartData = $this->statisticsService->getApplicationChartData($company->id);

        return view('hr.dashboard', compact('stats', 'recentVacancies', 'recentApplications', 'newApplications', 'chartData', 'company'));
    }

    /**
     * Show vacancies list.
     */
    public function vacancies(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        $vacancies = $this->vacancyService->getFilteredVacanciesForHr($request, $company->id);
        $specializations = Specialization::all();

        return view('hr.vacancies', compact('vacancies', 'specializations'));
    }

    /**
     * Show create vacancy form.
     */
    public function createVacancy()
    {
        $specializations = Specialization::all();
        return view('hr.vacancy.create', compact('specializations'));
    }

    /**
     * Store new vacancy.
     */
    public function storeVacancy(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'ai_prompt' => 'nullable|string',
            'specialization_id' => 'required|exists:specializations,id',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'experience_level' => 'required|in:no_experience,1-3_years,3-5_years,5+_years',
            'location' => 'required|string|max:255',
            'is_remote' => 'boolean',
        ]);

        $this->vacancyService->createVacancy($request->all(), $company->id);

        return redirect()->route('hr.vacancies')->with('success', 'Вакансия создана и отправлена на модерацию.');
    }

    /**
     * Show vacancy details.
     */
    public function showVacancy(Vacancy $vacancy)
    {
        $user = auth()->user();
        
        // Проверяем, что вакансия принадлежит компании пользователя
        if ($vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $vacancy->load(['specialization', 'applications']);
        return view('hr.vacancy.show', compact('vacancy'));
    }

    /**
     * Show edit vacancy form.
     */
    public function editVacancy(Vacancy $vacancy)
    {
        $user = auth()->user();
        
        // Проверяем, что вакансия принадлежит компании пользователя
        if ($vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $specializations = Specialization::all();
        return view('hr.vacancy.edit', compact('vacancy', 'specializations'));
    }

    /**
     * Update vacancy.
     */
    public function updateVacancy(Request $request, Vacancy $vacancy)
    {
        $user = auth()->user();
        
        // Проверяем, что вакансия принадлежит компании пользователя
        if ($vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'ai_prompt' => 'nullable|string',
            'specialization_id' => 'required|exists:specializations,id',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0|gte:salary_min',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'experience_level' => 'required|in:no_experience,1-3_years,3-5_years,5+_years',
            'location' => 'required|string|max:255',
            'is_remote' => 'boolean',
        ]);

        $this->vacancyService->updateVacancy($vacancy, $request->all());

        return redirect()->route('hr.vacancies')->with('success', 'Вакансия обновлена и отправлена на модерацию.');
    }

    /**
     * Delete vacancy.
     */
    public function deleteVacancy(Vacancy $vacancy)
    {
        $user = auth()->user();
        
        // Проверяем, что вакансия принадлежит компании пользователя
        if ($vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $this->vacancyService->deleteVacancy($vacancy);

        return redirect()->route('hr.vacancies')->with('success', 'Вакансия удалена.');
    }

    /**
     * Show applications list.
     */
    public function applications(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        $applications = $this->applicationService->getFilteredApplicationsForHr($request, $company->id);
        $vacancies = Vacancy::where('company_id', $company->id)->get();

        return view('hr.applications', compact('applications', 'vacancies'));
    }

    /**
     * Show application details.
     */
    public function showApplication(Application $application)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к вакансии компании пользователя
        if ($application->vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $application->load(['applicant', 'vacancy']);
        return view('hr.application.show', compact('application'));
    }

    /**
     * Update application status.
     */
    public function updateApplicationStatus(Request $request, Application $application)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к вакансии компании пользователя
        if ($application->vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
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
    }

    /**
     * Show general resume bank.
     */
    public function resumeBank(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        // Проверяем доступ к банку резюме
        if (!$company->hasResumeBankAccess()) {
            return view('hr.resume-bank-access-request', compact('company'));
        }

        // Получаем все заявки со статусами: rejected, archived, и с отклоненными офферами
        $query = Application::whereIn('status', ['rejected', 'archived'])
            ->orWhereHas('jobOffer', function($q) {
                $q->where('status', 'rejected');
            })
            ->with(['vacancy.company', 'vacancy.specialization', 'jobOffer']);

        // Фильтрация
        if ($request->has('specialization') && $request->specialization !== '') {
            $query->whereHas('vacancy.specialization', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->specialization . '%');
            });
        }

        if ($request->has('university') && $request->university !== '') {
            $query->where('university', 'like', '%' . $request->university . '%');
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('hr.resume-bank', compact('applications', 'company'));
    }

    /**
     * Request access to resume bank.
     */
    public function requestResumeBankAccess()
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        if ($company->hasResumeBankAccess()) {
            return redirect()->route('hr.resume-bank')
                ->with('info', 'У вас уже есть доступ к банку резюме.');
        }

        if ($company->hasRequestedResumeBankAccess()) {
            return redirect()->route('hr.resume-bank')
                ->with('info', 'Запрос на доступ к банку резюме уже отправлен и ожидает рассмотрения.');
        }

        try {
            $request = $company->requestResumeBankAccess($user);

            // Логирование
            activity()
                ->causedBy($user)
                ->performedOn($request)
                ->log('Запрошен доступ к банку резюме для компании: ' . $company->name);

            return redirect()->route('hr.dashboard')
                ->with('success', 'Запрос на доступ к банку резюме отправлен администратору.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('hr.dashboard')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Restore vacancy from archive.
     */
    public function restoreVacancy(Vacancy $vacancy)
    {
        $user = auth()->user();
        
        // Проверяем, что вакансия принадлежит компании пользователя
        if ($vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, что вакансия действительно в архиве
        if ($vacancy->status !== \App\Enums\VacancyStatus::ARCHIVED->value) {
            return redirect()->back()->with('error', 'Вакансия не находится в архиве.');
        }

        $vacancy->update([
            'status' => \App\Enums\VacancyStatus::PUBLISHED->value,
            'published_at' => now(),
        ]);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($vacancy)
            ->log('Вакансия возвращена из архива: ' . $vacancy->title);

        return redirect()->back()->with('success', 'Вакансия возвращена из архива и опубликована.');
    }

    /**
     * Send job offer to candidate.
     */
    public function sendJobOffer(Request $request, Application $application)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к вакансии компании пользователя
        if ($application->vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, что заявка имеет статус "accepted"
        if ($application->status !== 'accepted') {
            return redirect()->back()->with('error', 'Оффер можно отправить только кандидатам со статусом "Приглашен".');
        }

        $request->validate([
            'salary_gross' => 'required|numeric|min:0',
            'cover_letter' => 'required|string|max:5000',
        ]);

        try {
            DB::beginTransaction();
            
            // Создаём оффер
            $jobOffer = JobOffer::create([
                'application_id' => $application->id,
                'salary_gross' => $request->salary_gross,
                'cover_letter' => $request->cover_letter,
                'sent_by' => $user->id,
            ]);

            // Отправляем email ПЕРЕД обновлением статуса
            Mail::send('emails.job-offer', [
                'application' => $application->load(['vacancy.company']),
                'jobOffer' => $jobOffer,
            ], function ($message) use ($application) {
                $message->to($application->email)
                    ->subject('🎉 Предложение о работе от ' . $application->vacancy->company->name);
            });

            // Если email отправлен успешно, обновляем статус оффера
            $jobOffer->send();

            // Логирование
            activity()
                ->causedBy($user)
                ->performedOn($jobOffer)
                ->log('Отправлен оффер кандидату: ' . $application->full_name . ' на вакансию: ' . $application->vacancy->title);

            DB::commit();
            
            return redirect()->back()->with('success', 'Оффер отправлен кандидату на почту ' . $application->email);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ошибка при отправке оффера.');
        }
    }

    /**
     * Reject job offer (candidate rejected the offer).
     */
    public function rejectJobOffer(Application $application)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к вакансии компании пользователя
        if ($application->vacancy->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, что у заявки есть оффер
        $jobOffer = $application->jobOffer;
        if (!$jobOffer) {
            return redirect()->back()->with('error', 'У данной заявки нет оффера.');
        }

        // Проверяем, что оффер был отправлен
        if (!$jobOffer->isSent()) {
            return redirect()->back()->with('error', 'Можно отклонить только отправленный оффер.');
        }

        try {
            // Отклоняем оффер
            $jobOffer->reject();

            // Логирование
            activity()
                ->causedBy($user)
                ->performedOn($jobOffer)
                ->log('Кандидат отказался от оффера: ' . $application->full_name . ' на вакансию: ' . $application->vacancy->title);

            return redirect()->back()->with('info', 'Отмечено, что кандидат отказался от оффера.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Произошла ошибка при обновлении статуса оффера.');
        }
    }

    /**
     * Show internship applications list.
     */
    public function internships(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('home')
                ->with('error', 'Ваш HR-аккаунт не привязан к компании. Обратитесь к администратору.');
        }

        $query = InternshipApplication::where('company_id', $company->id)
            ->with(['specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('specialization') && $request->specialization !== '') {
            $query->where('specialization_id', $request->specialization);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('university_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $internshipApplications = $query->orderBy('created_at', 'desc')->paginate(15);
        $specializations = Specialization::all();

        // Статистика
        $stats = [
            'total' => InternshipApplication::where('company_id', $company->id)->count(),
            'pending' => InternshipApplication::where('company_id', $company->id)->pending()->count(),
            'approved' => InternshipApplication::where('company_id', $company->id)->approved()->count(),
            'rejected' => InternshipApplication::where('company_id', $company->id)->rejected()->count(),
        ];

        return view('hr.internships', compact('internshipApplications', 'specializations', 'stats'));
    }

    /**
     * Show internship application details.
     */
    public function showInternship(InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к компании пользователя
        if ($internship->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $internship->load(['specialization']);
        return view('hr.internship.show', compact('internship'));
    }

    /**
     * Approve internship application.
     */
    public function approveInternship(InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к компании пользователя
        if ($internship->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $internship->approve($user);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internship)
            ->log('Одобрена заявка на стажировку от ' . $internship->university_name);

        return redirect()->back()->with('success', 'Заявка на стажировку одобрена.');
    }

    /**
     * Reject internship application.
     */
    public function rejectInternship(Request $request, InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка относится к компании пользователя
        if ($internship->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $internship->reject($user, $request->rejection_reason);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internship)
            ->log('Отклонена заявка на стажировку от ' . $internship->university_name);

        return redirect()->back()->with('success', 'Заявка на стажировку отклонена.');
    }

    // ==================== NEW INTERNSHIP REQUESTS ====================

    /**
     * Show internship requests for HR company (new architecture).
     */
    public function requests(Request $request)
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $query = InternshipRequest::where('company_id', $companyId)
            ->with(['university', 'items.specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('university_id') && $request->university_id !== '') {
            $query->where('university_id', $request->university_id);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(15);

        // Статистика
        $stats = [
            'total' => InternshipRequest::where('company_id', $companyId)->count(),
            'pending' => InternshipRequest::where('company_id', $companyId)->where('status', 'pending')->count(),
            'approved' => InternshipRequest::where('company_id', $companyId)->where('status', 'approved')->count(),
            'rejected' => InternshipRequest::where('company_id', $companyId)->where('status', 'rejected')->count(),
        ];

        // Получаем список университетов, которые подавали заявки
        $universities = \App\Models\User::whereIn('id', function($query) use ($companyId) {
            $query->select('university_id')
                  ->from('internship_requests')
                  ->where('company_id', $companyId)
                  ->distinct();
        })->orderBy('name')->get();

        return view('hr.requests.index', compact('requests', 'stats', 'universities'));
    }

    /**
     * Show internship request details for HR.
     */
    public function showRequest(InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $internshipRequest->load(['university', 'items.specialization', 'processor']);

        return view('hr.requests.show', compact('internshipRequest'));
    }

    /**
     * Approve internship request.
     */
    public function approveRequest(InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $internshipRequest->approve($user);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internshipRequest)
            ->log('Одобрена заявка на стажировку от ' . $internshipRequest->university_name);

        return redirect()->back()->with('success', 'Заявка одобрена.');
    }

    /**
     * Reject internship request.
     */
    public function rejectRequest(Request $request, InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $internshipRequest->reject($user, $request->rejection_reason);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internshipRequest)
            ->log('Отклонена заявка на стажировку от ' . $internshipRequest->university_name);

        return redirect()->back()->with('success', 'Заявка отклонена.');
    }

    /**
     * Update actual students count for request item.
     */
    public function updateActualCount(Request $request, InternshipRequestItem $item)
    {
        $user = auth()->user();
        
        // Проверяем доступ через родительский request
        $internshipRequest = $item->request;
        if ($internshipRequest->company_id !== $user->company_id) {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, что заявка одобрена
        if ($internshipRequest->status !== 'approved') {
            return redirect()->back()->with('error', 'Можно указывать фактическое количество только для одобренных заявок.');
        }

        $request->validate([
            'students_actual' => 'required|integer|min:0',
        ]);

        $item->update([
            'students_actual' => $request->students_actual,
        ]);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($item)
            ->log('Обновлено фактическое количество студентов: ' . $request->students_actual . ' для направления ' . $item->specialization->name);

        return redirect()->back()->with('success', 'Фактическое количество студентов обновлено.');
    }
}
