<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Vacancy;
use App\Models\Application;
use App\Models\InternshipApplication;
use App\Models\InternshipRequest;
use App\Models\InternshipRequestItem;
use App\Models\ActivityLog;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use App\Enums\CompanyStatus;
use App\Enums\VacancyStatus;
use App\Enums\ApplicationStatus;
use App\Enums\InternshipStatus;
use App\Enums\JobOfferStatus;

class StatisticsService
{
    /**
     * Get admin dashboard statistics.
     */
    public function getAdminDashboardStats(): array
    {
        return [
            'companies' => [
                'total' => Company::count(),
                'pending' => Company::where('status', CompanyStatus::PENDING->value)->count(),
                'approved' => Company::where('status', CompanyStatus::APPROVED->value)->count(),
                'rejected' => Company::where('status', CompanyStatus::REJECTED->value)->count(),
                'suspended' => Company::where('status', CompanyStatus::SUSPENDED->value)->count(),
            ],
            'vacancies' => [
                'total' => Vacancy::count(),
                'pending' => Vacancy::where('status', VacancyStatus::PENDING->value)->count(),
                'published' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)->count(),
                'rejected' => Vacancy::where('status', VacancyStatus::REJECTED->value)->count(),
                'closed' => Vacancy::where('status', VacancyStatus::CLOSED->value)->count(),
            ],
            'applications' => [
                'total' => Application::count(),
                'new' => Application::where('status', ApplicationStatus::NEW->value)->count(),
                'reviewed' => Application::where('status', ApplicationStatus::REVIEWED->value)->count(),
                'accepted' => Application::where('status', ApplicationStatus::ACCEPTED->value)->count(),
                'rejected' => Application::where('status', ApplicationStatus::REJECTED->value)->count(),
            ],
            'internships' => [
                'total' => InternshipApplication::count(),
                'pending' => InternshipApplication::where('status', InternshipStatus::PENDING->value)->count(),
                'approved' => InternshipApplication::where('status', InternshipStatus::APPROVED->value)->count(),
                'rejected' => InternshipApplication::where('status', InternshipStatus::REJECTED->value)->count(),
            ],
        ];
    }

    /**
     * Get HR dashboard statistics for specific company.
     */
    public function getHrDashboardStats(int $companyId): array
    {
        return [
            'vacancies' => [
                'total' => Vacancy::where('company_id', $companyId)->count(),
                'published' => Vacancy::where('company_id', $companyId)->where('status', VacancyStatus::PUBLISHED->value)->count(),
                'pending' => Vacancy::where('company_id', $companyId)->where('status', VacancyStatus::PENDING->value)->count(),
                'rejected' => Vacancy::where('company_id', $companyId)->where('status', VacancyStatus::REJECTED->value)->count(),
                'closed' => Vacancy::where('company_id', $companyId)->where('status', VacancyStatus::CLOSED->value)->count(),
            ],
            'applications' => [
                'total' => Application::whereHas('vacancy', function($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->count(),
                'new' => Application::whereHas('vacancy', function($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', ApplicationStatus::NEW->value)->count(),
                'reviewed' => Application::whereHas('vacancy', function($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', ApplicationStatus::REVIEWED->value)->count(),
                'accepted' => Application::whereHas('vacancy', function($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', ApplicationStatus::ACCEPTED->value)->count(),
                'rejected' => Application::whereHas('vacancy', function($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', ApplicationStatus::REJECTED->value)->count(),
            ],
        ];
    }

    /**
     * Get University dashboard statistics for specific user.
     */
    public function getUniversityDashboardStats(int $userId): array
    {
        return [
            'internships' => [
                'total' => InternshipApplication::where('university_representative_id', $userId)->count(),
                'pending' => InternshipApplication::where('university_representative_id', $userId)->where('status', InternshipStatus::PENDING->value)->count(),
                'approved' => InternshipApplication::where('university_representative_id', $userId)->where('status', InternshipStatus::APPROVED->value)->count(),
                'rejected' => InternshipApplication::where('university_representative_id', $userId)->where('status', InternshipStatus::REJECTED->value)->count(),
            ],
            'available_vacancies' => [
                'total' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)->count(),
                'internships' => Vacancy::where('status', VacancyStatus::PUBLISHED->value)->where('employment_type', \App\Enums\EmploymentType::INTERNSHIP->value)->count(),
            ],
        ];
    }

    /**
     * Get recent activity logs.
     */
    public function getRecentActivity(int $limit = 10)
    {
        return ActivityLog::with('causer')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent companies.
     */
    public function getRecentCompanies(int $limit = 5)
    {
        return Company::with('platform')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent vacancies.
     */
    public function getRecentVacancies(int $limit = 5)
    {
        return Vacancy::with(['company', 'specialization'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent vacancies for specific company.
     */
    public function getRecentVacanciesForCompany(int $companyId, int $limit = 5)
    {
        return Vacancy::where('company_id', $companyId)
            ->with(['specialization'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent applications for specific company.
     */
    public function getRecentApplicationsForCompany(int $companyId, int $limit = 5)
    {
        return Application::whereHas('vacancy', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with(['vacancy'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent internships for specific user.
     */
    public function getRecentInternshipsForUser(int $userId, int $limit = 5)
    {
        return InternshipApplication::where('university_representative_id', $userId)
            ->with(['vacancy.company'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get available internships.
     */
    public function getAvailableInternships(int $limit = 5)
    {
        return Vacancy::where('status', VacancyStatus::PUBLISHED->value)
            ->where('employment_type', \App\Enums\EmploymentType::INTERNSHIP->value)
            ->with(['company', 'specialization'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get filtered companies for admin.
     */
    public function getFilteredCompaniesForAdmin(Request $request)
    {
        $query = Company::with(['platform']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('platform_id') && $request->platform_id !== '') {
            $query->where('platform_id', $request->platform_id);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get filtered activity logs.
     */
    public function getFilteredActivityLogs(Request $request)
    {
        $query = ActivityLog::with(['causer', 'subject']);

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where('description', 'like', "%{$search}%");
        }

        return $query->orderBy('created_at', 'desc')->paginate(20);
    }

    /**
     * Get recent applications for company (oldest first for new responses block).
     */
    public function getNewApplicationsForCompany(int $companyId, int $perPage = 10)
    {
        return Application::whereHas('vacancy', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->where('status', 'new') // Только новые заявки
            ->with(['vacancy'])
            ->orderBy('created_at', 'desc') // От новых к старым
            ->paginate($perPage);
    }

    /**
     * Get application statistics for charts (last 30 days).
     */
    public function getApplicationChartData(int $companyId, int $days = 30)
    {
        $startDate = now()->subDays($days);
        
        // Получаем статистику по заявкам
        $applications = Application::whereHas('vacancy', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        // Получаем статистику по офферам
        $jobOffers = JobOffer::whereHas('application.vacancy', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->where('sent_at', '>=', $startDate)
            ->selectRaw('DATE(sent_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        // Подготавливаем данные для графика
        $chartData = [
            'labels' => [],
            'datasets' => [
                [
                    'label' => 'Одобрены',
                    'data' => [],
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
                [
                    'label' => 'Отклонены',
                    'data' => [],
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                ],
                [
                    'label' => 'Архив',
                    'data' => [],
                    'borderColor' => '#6b7280',
                    'backgroundColor' => 'rgba(107, 114, 128, 0.1)',
                ],
                [
                    'label' => 'Офферы отправлены',
                    'data' => [],
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Офферы отклонены',
                    'data' => [],
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                ],
            ]
        ];

        // Создаем массив дат
        $dates = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = $date;
            $chartData['labels'][] = now()->subDays($i)->format('d.m');
        }

        // Инициализируем данные нулями
        $dataByStatus = [
            'accepted' => array_fill(0, $days, 0),
            'rejected' => array_fill(0, $days, 0),
            'archived' => array_fill(0, $days, 0),
            'offers_sent' => array_fill(0, $days, 0),
            'offers_rejected' => array_fill(0, $days, 0),
        ];

        // Заполняем данными по заявкам
        foreach ($applications as $app) {
            $dateIndex = array_search($app->date, $dates);
            if ($dateIndex !== false && isset($dataByStatus[$app->status])) {
                $dataByStatus[$app->status][$dateIndex] = $app->count;
            }
        }

        // Заполняем данными по офферам
        foreach ($jobOffers as $offer) {
            $dateIndex = array_search($offer->date, $dates);
            if ($dateIndex !== false) {
                if ($offer->status === JobOfferStatus::SENT->value) {
                    $dataByStatus['offers_sent'][$dateIndex] = $offer->count;
                } elseif ($offer->status === JobOfferStatus::REJECTED->value) {
                    $dataByStatus['offers_rejected'][$dateIndex] = $offer->count;
                }
            }
        }

        // Присваиваем данные к графикам
        $chartData['datasets'][0]['data'] = $dataByStatus['accepted'];
        $chartData['datasets'][1]['data'] = $dataByStatus['rejected'];
        $chartData['datasets'][2]['data'] = $dataByStatus['archived'];
        $chartData['datasets'][3]['data'] = $dataByStatus['offers_sent'];
        $chartData['datasets'][4]['data'] = $dataByStatus['offers_rejected'];

        return $chartData;
    }

    /**
     * Get advanced statistics for admin.
     */
    public function getAdvancedAdminStats()
    {
        // Топ компаний по количеству откликов
        $topCompaniesByApplications = Company::withCount('applications')
            ->orderBy('applications_count', 'desc')
            ->limit(10)
            ->get();

        // Топ вакансий по количеству откликов
        $topVacanciesByApplications = Vacancy::with(['company', 'specialization'])
            ->withCount('applications')
            ->orderBy('applications_count', 'desc')
            ->limit(10)
            ->get();

        // Средняя зарплата по компаниям
        $averageSalaryByCompany = Vacancy::select('company_id')
            ->selectRaw('AVG((salary_min + salary_max) / 2) as avg_salary')
            ->whereNotNull('salary_min')
            ->whereNotNull('salary_max')
            ->groupBy('company_id')
            ->with('company')
            ->orderBy('avg_salary', 'desc')
            ->limit(10)
            ->get();

        // Конверсия откликов по компаниям
        $conversionByCompany = Company::select('companies.*')
            ->selectRaw('
                (SELECT COUNT(*) FROM applications 
                 INNER JOIN vacancies ON applications.vacancy_id = vacancies.id 
                 WHERE vacancies.company_id = companies.id) as total_applications,
                (SELECT COUNT(*) FROM applications 
                 INNER JOIN vacancies ON applications.vacancy_id = vacancies.id 
                 WHERE vacancies.company_id = companies.id AND applications.status = "accepted") as accepted_applications
            ')
            ->having('total_applications', '>', 0)
            ->orderByRaw('(accepted_applications / total_applications) DESC')
            ->limit(10)
            ->get();

        // Статистика откликов за последние 30 дней
        $applicationsLast30Days = Application::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        // Подготовка данных для графика
        $chartData = $this->prepareApplicationsChartData($applicationsLast30Days, 30);

        // Статистика по специализациям
        $applicationsBySpecialization = \Illuminate\Support\Facades\DB::table('specializations')
            ->select('specializations.id', 'specializations.name')
            ->selectRaw('COUNT(DISTINCT vacancies.id) as vacancies_count')
            ->selectRaw('COALESCE(SUM(vacancy_applications.applications_count), 0) as applications_count')
            ->leftJoin('vacancies', 'vacancies.specialization_id', '=', 'specializations.id')
            ->leftJoin(
                \Illuminate\Support\Facades\DB::raw('(SELECT vacancy_id, COUNT(*) as applications_count FROM applications GROUP BY vacancy_id) as vacancy_applications'),
                'vacancies.id', '=', 'vacancy_applications.vacancy_id'
            )
            ->groupBy('specializations.id', 'specializations.name')
            ->orderBy('applications_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return (object)[
                    'specialization' => (object)[
                        'name' => $item->name
                    ],
                    'vacancies_count' => $item->vacancies_count,
                    'applications_count' => $item->applications_count,
                ];
            });

        // Статистика офферов
        $offerStats = [
            'total' => JobOffer::count(),
            'sent' => JobOffer::where('status', 'sent')->count(),
            'accepted' => JobOffer::where('status', 'accepted')->count(),
            'rejected' => JobOffer::where('status', 'rejected')->count(),
        ];

        // Средняя зарплата в офферах
        $avgOfferSalary = JobOffer::avg('salary_gross');

        // Общие метрики по AI
        $totalApplications = Application::count();
        $aiValues = Application::whereNotNull('ai_procent')->pluck('ai_procent')->sort()->values();
        $aiCount = $aiValues->count();
        $medianAi = null;
        if ($aiCount > 0) {
            $medianAi = $aiCount % 2 ? $aiValues[intval($aiCount/2)] : intval(round(($aiValues[$aiCount/2 - 1] + $aiValues[$aiCount/2]) / 2));
        }

        return [
            'topCompaniesByApplications' => $topCompaniesByApplications,
            'topVacanciesByApplications' => $topVacanciesByApplications,
            'averageSalaryByCompany' => $averageSalaryByCompany,
            'conversionByCompany' => $conversionByCompany,
            'chartData' => $chartData,
            'applicationsBySpecialization' => $applicationsBySpecialization,
            'offerStats' => $offerStats,
            'avgOfferSalary' => $avgOfferSalary,
            'aiStats' => [
                'total_applications' => $totalApplications,
                'median_ai_percent' => $medianAi,
            ],
        ];
    }

    /**
     * Prepare chart data for applications.
     */
    private function prepareApplicationsChartData($applications, int $days = 30)
    {
        $chartData = [
            'labels' => [],
            'datasets' => [
                [
                    'label' => 'Новые',
                    'data' => [],
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                ],
                [
                    'label' => 'На рассмотрении',
                    'data' => [],
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Принятые',
                    'data' => [],
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
                [
                    'label' => 'Отклоненные',
                    'data' => [],
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                ],
            ]
        ];

        // Создаем массив дат
        $dates = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = $date;
            $chartData['labels'][] = now()->subDays($i)->format('d.m');
        }

        // Инициализируем данные нулями
        $dataByStatus = [
            'new' => array_fill(0, $days, 0),
            'reviewed' => array_fill(0, $days, 0),
            'accepted' => array_fill(0, $days, 0),
            'rejected' => array_fill(0, $days, 0),
        ];

        // Заполняем реальными данными
        foreach ($applications as $app) {
            $dateIndex = array_search($app->date, $dates);
            if ($dateIndex !== false && isset($dataByStatus[$app->status])) {
                $dataByStatus[$app->status][$dateIndex] = $app->count;
            }
        }

        // Присваиваем данные к графикам
        $chartData['datasets'][0]['data'] = $dataByStatus['new'];
        $chartData['datasets'][1]['data'] = $dataByStatus['reviewed'];
        $chartData['datasets'][2]['data'] = $dataByStatus['accepted'];
        $chartData['datasets'][3]['data'] = $dataByStatus['rejected'];

        return $chartData;
    }

    /**
     * Get employee movement tracking statistics.
     * Detects employees moving between OEZ companies by email.
     */
    public function getEmployeeMovementStats(): array
    {
        $employeeHistory = \App\Models\EmployeeHistory::with(['company'])
            ->orderBy('email')
            ->orderBy('start_date')
            ->get();

        // Группируем по email для поиска перемещений
        $movementsByEmail = [];
        $totalEmployees = $employeeHistory->groupBy('email')->count();
        $movedEmployees = 0;
        
        foreach ($employeeHistory->groupBy('email') as $email => $histories) {
            if ($histories->count() > 1) {
                $movedEmployees++;
                $movements = [];
                
                for ($i = 0; $i < $histories->count() - 1; $i++) {
                    $from = $histories[$i];
                    $to = $histories[$i + 1];
                    
                    // Проверяем, что это переход между разными компаниями
                    if ($from->company_id !== $to->company_id) {
                        $movements[] = [
                            'from_company' => $from->company->name,
                            'to_company' => $to->company->name,
                            'from_position' => $from->position,
                            'to_position' => $to->position,
                            'moved_at' => $to->start_date,
                        ];
                    }
                }
                
                if (!empty($movements)) {
                    $movementsByEmail[$email] = [
                        'full_name' => $histories->last()->full_name,
                        'movements' => $movements,
                        'total_moves' => count($movements),
                    ];
                }
            }
        }

        // Топ компаний по притоку сотрудников (куда пришли)
        $incomingByCompany = [];
        foreach ($movementsByEmail as $moves) {
            foreach ($moves['movements'] as $movement) {
                $companyName = $movement['to_company'];
                if (!isset($incomingByCompany[$companyName])) {
                    $incomingByCompany[$companyName] = 0;
                }
                $incomingByCompany[$companyName]++;
            }
        }
        arsort($incomingByCompany);

        // Топ компаний по оттоку сотрудников (откуда ушли)
        $outgoingByCompany = [];
        foreach ($movementsByEmail as $moves) {
            foreach ($moves['movements'] as $movement) {
                $companyName = $movement['from_company'];
                if (!isset($outgoingByCompany[$companyName])) {
                    $outgoingByCompany[$companyName] = 0;
                }
                $outgoingByCompany[$companyName]++;
            }
        }
        arsort($outgoingByCompany);

        return [
            'total_employees' => $totalEmployees,
            'moved_employees' => $movedEmployees,
            'retention_rate' => $totalEmployees > 0 ? round((($totalEmployees - $movedEmployees) / $totalEmployees) * 100, 1) : 0,
            'movements' => $movementsByEmail,
            'top_incoming_companies' => array_slice($incomingByCompany, 0, 10, true),
            'top_outgoing_companies' => array_slice($outgoingByCompany, 0, 10, true),
        ];
    }

    /**
     * Get detailed employee movements for admin view.
     */
    public function getDetailedEmployeeMovements(int $limit = 50): array
    {
        $employeeHistory = \App\Models\EmployeeHistory::with(['company'])
            ->orderBy('email')
            ->orderBy('start_date', 'desc')
            ->get();

        $movements = [];
        
        foreach ($employeeHistory->groupBy('email') as $email => $histories) {
            if ($histories->count() > 1) {
                $sortedHistories = $histories->sortBy('start_date')->values();
                
                for ($i = 0; $i < $sortedHistories->count() - 1; $i++) {
                    $from = $sortedHistories[$i];
                    $to = $sortedHistories[$i + 1];
                    
                    if ($from->company_id !== $to->company_id) {
                        $movements[] = [
                            'employee_name' => $to->full_name,
                            'email' => $email,
                            'from_company' => $from->company->name,
                            'to_company' => $to->company->name,
                            'from_position' => $from->position,
                            'to_position' => $to->position,
                            'from_salary' => $from->salary,
                            'to_salary' => $to->salary,
                            'salary_change' => $to->salary && $from->salary ? round((($to->salary - $from->salary) / $from->salary) * 100, 1) : null,
                            'moved_at' => $to->start_date,
                            'worked_at_previous' => $from->getDurationInMonths(),
                        ];
                    }
                }
            }
        }

        // Сортируем по дате перехода (новые сначала)
        usort($movements, function($a, $b) {
            return $b['moved_at'] <=> $a['moved_at'];
        });

        return array_slice($movements, 0, $limit);
    }

    /**
     * Get current employees count by company.
     */
    public function getCurrentEmployeesByCompany(): array
    {
        return \App\Models\EmployeeHistory::current()
            ->selectRaw('company_id, COUNT(*) as count')
            ->groupBy('company_id')
            ->with('company')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->company->name => $item->count];
            })
            ->toArray();
    }

    /**
     * Get internship conversion statistics (new architecture).
     */
    public function getInternshipConversionStats(): array
    {
        $requests = InternshipRequest::with(['items', 'company', 'university'])->get();
        
        $totalRequests = $requests->count();
        $totalPlanned = 0;
        $totalActual = 0;
        $byCompany = [];
        $byUniversity = [];
        $topConversions = [];
        $lowConversions = [];

        foreach ($requests as $request) {
            $planned = $request->total_planned_students;
            $actual = $request->total_actual_students;
            
            $totalPlanned += $planned;
            $totalActual += $actual;

            // По компаниям
            $companyName = $request->company->name;
            if (!isset($byCompany[$companyName])) {
                $byCompany[$companyName] = [
                    'requests' => 0,
                    'planned' => 0,
                    'actual' => 0,
                    'conversion' => 0,
                ];
            }
            $byCompany[$companyName]['requests']++;
            $byCompany[$companyName]['planned'] += $planned;
            $byCompany[$companyName]['actual'] += $actual;

            // По университетам
            $uniName = $request->university_name;
            if (!isset($byUniversity[$uniName])) {
                $byUniversity[$uniName] = [
                    'requests' => 0,
                    'planned' => 0,
                    'actual' => 0,
                    'conversion' => 0,
                ];
            }
            $byUniversity[$uniName]['requests']++;
            $byUniversity[$uniName]['planned'] += $planned;
            $byUniversity[$uniName]['actual'] += $actual;

            // Для топов конверсии (только если есть факт)
            if ($actual > 0 && $planned > 0) {
                $conversionRate = round(($actual / $planned) * 100, 1);
                $topConversions[] = [
                    'id' => $request->id,
                    'company' => $companyName,
                    'university' => $uniName,
                    'planned' => $planned,
                    'actual' => $actual,
                    'conversion' => $conversionRate,
                ];
            }
        }

        // Вычисляем конверсию для компаний
        foreach ($byCompany as &$data) {
            if ($data['planned'] > 0) {
                $data['conversion'] = round(($data['actual'] / $data['planned']) * 100, 1);
            }
        }

        // Вычисляем конверсию для университетов
        foreach ($byUniversity as &$data) {
            if ($data['planned'] > 0) {
                $data['conversion'] = round(($data['actual'] / $data['planned']) * 100, 1);
            }
        }

        // Сортируем топы
        usort($topConversions, function($a, $b) {
            return $b['conversion'] <=> $a['conversion'];
        });

        $lowConversions = array_slice(array_reverse($topConversions), 0, 10);
        $topConversions = array_slice($topConversions, 0, 10);

        // Сортируем по конверсии
        uasort($byCompany, function($a, $b) {
            return $b['conversion'] <=> $a['conversion'];
        });

        uasort($byUniversity, function($a, $b) {
            return $b['conversion'] <=> $a['conversion'];
        });

        return [
            'total_requests' => $totalRequests,
            'total_planned' => $totalPlanned,
            'total_actual' => $totalActual,
            'overall_conversion' => $totalPlanned > 0 ? round(($totalActual / $totalPlanned) * 100, 1) : 0,
            'by_company' => $byCompany,
            'by_university' => $byUniversity,
            'top_conversions' => $topConversions,
            'low_conversions' => $lowConversions,
        ];
    }

    /**
     * Get internship conversion statistics for specific company.
     */
    public function getCompanyInternshipStats(int $companyId): array
    {
        $requests = InternshipRequest::where('company_id', $companyId)
            ->with(['items.specialization', 'university'])
            ->get();

        $totalRequests = $requests->count();
        $totalPlanned = 0;
        $totalActual = 0;
        $bySpecialization = [];
        $byUniversity = [];
        $timeline = [];

        foreach ($requests as $request) {
            $planned = $request->total_planned_students;
            $actual = $request->total_actual_students;
            
            $totalPlanned += $planned;
            $totalActual += $actual;

            // По специализациям
            foreach ($request->items as $item) {
                $specName = $item->specialization->name;
                if (!isset($bySpecialization[$specName])) {
                    $bySpecialization[$specName] = [
                        'planned' => 0,
                        'actual' => 0,
                        'conversion' => 0,
                    ];
                }
                $bySpecialization[$specName]['planned'] += $item->students_planned;
                $bySpecialization[$specName]['actual'] += $item->students_actual ?? 0;
            }

            // По университетам
            $uniName = $request->university_name;
            if (!isset($byUniversity[$uniName])) {
                $byUniversity[$uniName] = [
                    'requests' => 0,
                    'planned' => 0,
                    'actual' => 0,
                    'conversion' => 0,
                ];
            }
            $byUniversity[$uniName]['requests']++;
            $byUniversity[$uniName]['planned'] += $planned;
            $byUniversity[$uniName]['actual'] += $actual;

            // Временная шкала
            if ($actual > 0) {
                $timeline[] = [
                    'date' => $request->created_at->format('Y-m-d'),
                    'university' => $uniName,
                    'planned' => $planned,
                    'actual' => $actual,
                ];
            }
        }

        // Вычисляем конверсию
        foreach ($bySpecialization as &$data) {
            if ($data['planned'] > 0) {
                $data['conversion'] = round(($data['actual'] / $data['planned']) * 100, 1);
            }
        }

        foreach ($byUniversity as &$data) {
            if ($data['planned'] > 0) {
                $data['conversion'] = round(($data['actual'] / $data['planned']) * 100, 1);
            }
        }

        // Сортируем
        uasort($bySpecialization, function($a, $b) {
            return $b['planned'] <=> $a['planned'];
        });

        uasort($byUniversity, function($a, $b) {
            return $b['planned'] <=> $a['planned'];
        });

        return [
            'total_requests' => $totalRequests,
            'total_planned' => $totalPlanned,
            'total_actual' => $totalActual,
            'overall_conversion' => $totalPlanned > 0 ? round(($totalActual / $totalPlanned) * 100, 1) : 0,
            'by_specialization' => $bySpecialization,
            'by_university' => $byUniversity,
            'timeline' => $timeline,
        ];
    }
}
