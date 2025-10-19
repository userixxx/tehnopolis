<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\HrController;
use App\Http\Controllers\Web\UniversityController;
use App\Http\Controllers\Web\ApplicantController;
use App\Http\Controllers\Web\VacancyController;
use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\MessageController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Тест SMTP (временно для тестирования)
Route::get('/test-smtp', function () {
    try {
        $email = request('email', 'test@example.com');
        \Mail::to($email)->send(new \App\Mail\TestMail());
        return response()->json([
            'success' => true,
            'message' => 'Письмо отправлено на ' . $email,
            'time' => now()->format('d.m.Y H:i:s')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'time' => now()->format('d.m.Y H:i:s')
        ], 500);
    }
})->name('test.smtp');

// Аутентификация
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Публичные вакансии
Route::get('/vacancies', [VacancyController::class, 'public'])->name('vacancies.public');
Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show'])->name('vacancies.show');

// Публичные стажировки
Route::get('/internships', [VacancyController::class, 'publicInternships'])->name('internships.public');
Route::get('/internships/{internship}', [VacancyController::class, 'showInternship'])->name('internships.show');

// Отклики на вакансии (публичные)
Route::post('/vacancies/{vacancy}/applications', [ApplicationController::class, 'store'])->name('applications.store');

// Сообщения (только для авторизованных пользователей)
Route::middleware('auth')->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/sent', [MessageController::class, 'sent'])->name('sent');
    Route::get('/conversation/{user}/{vacancy?}', [MessageController::class, 'conversation'])->name('conversation');
    Route::get('/{message}', [MessageController::class, 'show'])->name('show');
    Route::post('/', [MessageController::class, 'store'])->name('store');
    Route::post('/{message}/read', [MessageController::class, 'markAsRead'])->name('read');
    
    // AJAX API endpoints
    Route::get('/api/unread-count', [MessageController::class, 'unreadCount'])->name('unread-count');
    Route::get('/api/new/{user}', [MessageController::class, 'getNewMessages'])->name('get-new');
    Route::post('/api/send', [MessageController::class, 'sendAjax'])->name('send-ajax');
});

// Админ-панель
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
    Route::get('/companies/{company}', [AdminController::class, 'showCompany'])->name('companies.show');
    Route::post('/companies/{company}/approve', [AdminController::class, 'approveCompany'])->name('companies.approve');
    Route::post('/companies/{company}/reject', [AdminController::class, 'rejectCompany'])->name('companies.reject');
    Route::post('/companies/{company}/suspend', [AdminController::class, 'suspendCompany'])->name('companies.suspend');
    Route::post('/companies/{company}/impersonate', [AdminController::class, 'impersonateCompany'])->name('companies.impersonate');
    Route::post('/companies/{company}/resume-bank-access/approve', [AdminController::class, 'approveResumeBankAccess'])->name('companies.resume-bank-access.approve');
    Route::post('/companies/{company}/resume-bank-access/reject', [AdminController::class, 'rejectResumeBankAccess'])->name('companies.resume-bank-access.reject');
    Route::get('/resume-bank-access-requests', [AdminController::class, 'resumeBankAccessRequests'])->name('resume-bank-access-requests');
    Route::get('/vacancies', [AdminController::class, 'vacancies'])->name('vacancies');
    Route::get('/vacancies/{vacancy}', [AdminController::class, 'showVacancy'])->name('vacancies.show');
    Route::post('/vacancies/{vacancy}/approve', [AdminController::class, 'approveVacancy'])->name('vacancies.approve');
    Route::post('/vacancies/{vacancy}/reject', [AdminController::class, 'rejectVacancy'])->name('vacancies.reject');
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs');
    Route::get('/pending-users', [AdminController::class, 'pendingUsers'])->name('pending-users');
    Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::post('/stop-impersonation', [AdminController::class, 'stopImpersonation'])->name('stop-impersonation');
});

// HR-панель
Route::middleware(['auth', 'role:hr'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [HrController::class, 'dashboard'])->name('dashboard');
    Route::get('/vacancies', [HrController::class, 'vacancies'])->name('vacancies');
    Route::get('/vacancies/create', [HrController::class, 'createVacancy'])->name('vacancies.create');
    Route::post('/vacancies', [HrController::class, 'storeVacancy'])->name('vacancies.store');
    Route::get('/vacancies/{vacancy}', [HrController::class, 'showVacancy'])->name('vacancies.show');
    Route::get('/vacancies/{vacancy}/edit', [HrController::class, 'editVacancy'])->name('vacancies.edit');
    Route::put('/vacancies/{vacancy}', [HrController::class, 'updateVacancy'])->name('vacancies.update');
    Route::delete('/vacancies/{vacancy}', [HrController::class, 'deleteVacancy'])->name('vacancies.delete');
    Route::get('/applications', [HrController::class, 'applications'])->name('applications');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::get('/applications/{application}/resume', [ApplicationController::class, 'downloadResume'])->name('applications.resume');
    Route::get('/resume-bank', [HrController::class, 'resumeBank'])->name('resume-bank');
    Route::post('/resume-bank/request-access', [HrController::class, 'requestResumeBankAccess'])->name('resume-bank.request-access');
    Route::post('/vacancies/{vacancy}/restore', [HrController::class, 'restoreVacancy'])->name('vacancies.restore');
    
    // Job Offers
    Route::post('/applications/{application}/send-offer', [HrController::class, 'sendJobOffer'])->name('applications.send-offer');
    Route::post('/applications/{application}/reject-offer', [HrController::class, 'rejectJobOffer'])->name('applications.reject-offer');
    
    // Internship Applications (OLD)
    Route::get('/internships', [HrController::class, 'internships'])->name('internships');
    Route::get('/internships/{internship}', [HrController::class, 'showInternship'])->name('internships.show');
    Route::post('/internships/{internship}/approve', [HrController::class, 'approveInternship'])->name('internships.approve');
    Route::post('/internships/{internship}/reject', [HrController::class, 'rejectInternship'])->name('internships.reject');
    
    // Internship Requests (NEW architecture)
    Route::get('/requests', [HrController::class, 'requests'])->name('requests');
    Route::get('/requests/{internshipRequest}', [HrController::class, 'showRequest'])->name('requests.show');
    Route::post('/requests/{internshipRequest}/approve', [HrController::class, 'approveRequest'])->name('requests.approve');
    Route::post('/requests/{internshipRequest}/reject', [HrController::class, 'rejectRequest'])->name('requests.reject');
    Route::post('/requests/items/{item}/actual', [HrController::class, 'updateActualCount'])->name('requests.items.actual');
});

// ВУЗ-панель
Route::middleware(['auth', 'role:university'])->prefix('university')->name('university.')->group(function () {
    Route::get('/dashboard', [UniversityController::class, 'dashboard'])->name('dashboard');
    Route::get('/internships', [UniversityController::class, 'internships'])->name('internships');
    Route::get('/internships/create', [UniversityController::class, 'createInternship'])->name('internships.create');
    Route::post('/internships', [UniversityController::class, 'storeInternship'])->name('internships.store');
    Route::get('/internships/{internship}', [UniversityController::class, 'showInternship'])->name('internships.show');
    Route::get('/internships/{internship}/edit', [UniversityController::class, 'editInternship'])->name('internships.edit');
    Route::put('/internships/{internship}', [UniversityController::class, 'updateInternship'])->name('internships.update');
    Route::delete('/internships/{internship}', [UniversityController::class, 'deleteInternship'])->name('internships.delete');
    
    // New Internship Requests (новая архитектура)
    Route::get('/requests', [UniversityController::class, 'requests'])->name('requests');
    Route::get('/requests/create', [UniversityController::class, 'createRequest'])->name('requests.create');
    Route::post('/requests', [UniversityController::class, 'storeRequest'])->name('requests.store');
    Route::get('/requests/{internshipRequest}', [UniversityController::class, 'showRequest'])->name('requests.show');
    Route::get('/requests/{internshipRequest}/edit', [UniversityController::class, 'editRequest'])->name('requests.edit');
    Route::put('/requests/{internshipRequest}', [UniversityController::class, 'updateRequest'])->name('requests.update');
    Route::delete('/requests/{internshipRequest}', [UniversityController::class, 'deleteRequest'])->name('requests.delete');
});

// Панель соискателя
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', [ApplicantController::class, 'dashboard'])->name('dashboard');
    Route::get('/applications', [ApplicantController::class, 'myApplications'])->name('applications');
});

