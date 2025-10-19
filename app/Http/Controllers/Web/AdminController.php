<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Vacancy;
use App\Models\Application;
use App\Models\InternshipApplication;
use App\Models\ActivityLog;
use App\Models\Specialization;
use App\Models\Platform;
use App\Services\StatisticsService;
use App\Services\ModerationService;
use App\Services\VacancyService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(
        private StatisticsService $statisticsService,
        private ModerationService $moderationService,
        private VacancyService $vacancyService
    ) {
        //
    }

    // Middleware будет применен через маршруты

    /**
     * Show admin dashboard.
     */
    public function dashboard()
    {
        $stats = $this->statisticsService->getAdminDashboardStats();
        $recentActivity = $this->statisticsService->getRecentActivity();
        $recentCompanies = $this->statisticsService->getRecentCompanies();
        $recentVacancies = $this->statisticsService->getRecentVacancies();

        return view('admin.dashboard', compact('stats', 'recentActivity', 'recentCompanies', 'recentVacancies'));
    }

    /**
     * Show advanced statistics page.
     */
    public function statistics()
    {
        $advancedStats = $this->statisticsService->getAdvancedAdminStats();
        $employeeMovements = $this->statisticsService->getEmployeeMovementStats();
        $detailedMovements = $this->statisticsService->getDetailedEmployeeMovements(20);
        $currentEmployees = $this->statisticsService->getCurrentEmployeesByCompany();
        $internshipConversion = $this->statisticsService->getInternshipConversionStats();
        
        return view('admin.statistics', array_merge($advancedStats, [
            'employeeMovements' => $employeeMovements,
            'detailedMovements' => $detailedMovements,
            'currentEmployees' => $currentEmployees,
            'internshipConversion' => $internshipConversion,
        ]));
    }

    /**
     * Show companies management page.
     */
    public function companies(Request $request)
    {
        $companies = $this->statisticsService->getFilteredCompaniesForAdmin($request);
        $platforms = Platform::all();

        return view('admin.companies', compact('companies', 'platforms'));
    }

    /**
     * Show company details.
     */
    public function showCompany(Company $company)
    {
        $company->load(['platform', 'users']);
        return view('admin.company.show', compact('company'));
    }

    /**
     * Approve company.
     */
    public function approveCompany(Request $request, Company $company)
    {
        $this->moderationService->approveCompany($company);

        return redirect()->back()->with('success', 'Компания успешно одобрена.');
    }

    /**
     * Reject company.
     */
    public function rejectCompany(Request $request, Company $company)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $this->moderationService->rejectCompany($company, $request->rejection_reason);

        return redirect()->back()->with('success', 'Компания отклонена.');
    }

    /**
     * Suspend company.
     */
    public function suspendCompany(Request $request, Company $company)
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500'
        ]);

        $this->moderationService->suspendCompany($company, $request->suspension_reason);

        return redirect()->back()->with('success', 'Компания заблокирована.');
    }

    /**
     * Show vacancies management page.
     */
    public function vacancies(Request $request)
    {
        $vacancies = $this->vacancyService->getFilteredVacanciesForAdmin($request);
        $specializations = Specialization::all();

        return view('admin.vacancies', compact('vacancies', 'specializations'));
    }

    /**
     * Show vacancy details.
     */
    public function showVacancy(Vacancy $vacancy)
    {
        $vacancy->load(['company', 'specialization', 'applications']);
        return view('admin.vacancy.show', compact('vacancy'));
    }

    /**
     * Approve vacancy.
     */
    public function approveVacancy(Request $request, Vacancy $vacancy)
    {
        $this->moderationService->approveVacancy($vacancy);

        return redirect()->back()->with('success', 'Вакансия успешно одобрена.');
    }

    /**
     * Reject vacancy.
     */
    public function rejectVacancy(Request $request, Vacancy $vacancy)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $this->moderationService->rejectVacancy($vacancy, $request->rejection_reason);

        return redirect()->back()->with('success', 'Вакансия отклонена.');
    }

    /**
     * Show activity logs.
     */
    public function activityLogs(Request $request)
    {
        $logs = $this->statisticsService->getFilteredActivityLogs($request);

        return view('admin.activity-logs', compact('logs'));
    }

    /**
     * Show pending users for approval.
     */
    public function pendingUsers(Request $request)
    {
        $query = \App\Models\User::pending()->with(['company', 'approver']);

        // Фильтрация
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.pending-users', compact('users'));
    }

    /**
     * Approve a user.
     */
    public function approveUser(\App\Models\User $user)
    {
        $user->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // Логирование
        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->log('Одобрен пользователь: ' . $user->full_name . ' (' . $user->email . ')');

        return redirect()->back()->with('success', 'Пользователь одобрен.');
    }

    /**
     * Reject a user.
     */
    public function rejectUser(Request $request, \App\Models\User $user)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $user->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // Логирование
        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->log('Отклонен пользователь: ' . $user->full_name . ' (' . $user->email . ') - Причина: ' . $request->rejection_reason);

        return redirect()->back()->with('success', 'Пользователь отклонен.');
    }

    /**
     * Impersonate a company (enter as company).
     */
    public function impersonateCompany(Company $company)
    {
        $admin = auth()->user();
        
        // Проверяем, что пользователь - администратор
        if (!$admin->isAdmin()) {
            abort(403, 'Доступ запрещен.');
        }

        // Проверяем, что администратор не имперсонирует кого-то уже
        if ($admin->isImpersonating()) {
            return redirect()->back()->with('error', 'Вы уже находитесь в режиме impersonation. Сначала выйдите из текущего режима.');
        }

        // Проверяем, что компания одобрена
        if (!$company->isApproved()) {
            return redirect()->back()->with('error', 'Нельзя войти от имени неодобренной компании.');
        }

        // Получаем HR пользователя компании
        $hrUser = $company->users()->where('role', 'hr')->first();
        
        if (!$hrUser) {
            return redirect()->back()->with('error', 'У компании нет HR пользователя.');
        }

        // Проверяем, что администратор не пытается имперсонировать сам себя
        if ($admin->id === $hrUser->id) {
            return redirect()->back()->with('error', 'Нельзя имперсонировать самого себя.');
        }

        try {
            // Начинаем impersonation
            $admin->startImpersonating($hrUser);

            // Логирование
            activity()
                ->causedBy($admin)
                ->performedOn($company)
                ->log('Администратор вошел от имени компании: ' . $company->name);

            return redirect()->route('hr.dashboard')
                ->with('success', 'Вы вошли от имени компании ' . $company->name);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Stop impersonation.
     */
    public function stopImpersonation()
    {
        $admin = auth()->user();
        
        if (!$admin->isImpersonating()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Вы не находитесь в режиме impersonation.');
        }

        $impersonatedUser = $admin->getImpersonatedUser();
        $company = $impersonatedUser ? $impersonatedUser->company : null;

        // Останавливаем impersonation
        $admin->stopImpersonating();

        // Логирование
        if ($company) {
            activity()
                ->causedBy($admin)
                ->performedOn($company)
                ->log('Администратор вышел из режима impersonation компании: ' . $company->name);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Вы вышли из режима impersonation.');
    }

    /**
     * Approve resume bank access for company.
     */
    public function approveResumeBankAccess(Company $company)
    {
        $admin = auth()->user();
        
        if (!$admin->isAdmin()) {
            abort(403, 'Доступ запрещен.');
        }

        if (!$company->hasRequestedResumeBankAccess()) {
            return redirect()->back()->with('error', 'Компания не запрашивала доступ к банку резюме.');
        }

        try {
            $company->approveResumeBankAccess($admin);

            // Логирование
            activity()
                ->causedBy($admin)
                ->performedOn($company)
                ->log('Одобрен доступ к банку резюме для компании: ' . $company->name);

            return redirect()->back()->with('success', 'Доступ к банку резюме одобрен для компании ' . $company->name);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject resume bank access for company.
     */
    public function rejectResumeBankAccess(Request $request, Company $company)
    {
        $admin = auth()->user();
        
        if (!$admin->isAdmin()) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if (!$company->hasRequestedResumeBankAccess()) {
            return redirect()->back()->with('error', 'Компания не запрашивала доступ к банку резюме.');
        }

        try {
            $company->rejectResumeBankAccess($admin, $request->rejection_reason);

            // Логирование
            activity()
                ->causedBy($admin)
                ->performedOn($company)
                ->log('Отклонен доступ к банку резюме для компании: ' . $company->name . ' - Причина: ' . $request->rejection_reason);

            return redirect()->back()->with('success', 'Доступ к банку резюме отклонен для компании ' . $company->name);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show companies with resume bank access requests.
     */
    public function resumeBankAccessRequests(Request $request)
    {
        $query = \App\Models\ResumeBankAccessRequest::with(['company', 'requestedBy', 'processedBy']);
        
        // Фильтр по статусу
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        } else {
            // По умолчанию показываем pending запросы
            $query->pending();
        }
        
        $requests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Статистика для фильтров
        $stats = [
            'all' => \App\Models\ResumeBankAccessRequest::count(),
            'pending' => \App\Models\ResumeBankAccessRequest::pending()->count(),
            'approved' => \App\Models\ResumeBankAccessRequest::approved()->count(),
            'rejected' => \App\Models\ResumeBankAccessRequest::rejected()->count(),
        ];

        return view('admin.resume-bank-access-requests', compact('requests', 'stats'));
    }
}
