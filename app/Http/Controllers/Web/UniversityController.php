<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\InternshipApplication;
use App\Models\InternshipRequest;
use App\Models\InternshipRequestItem;
use App\Models\Company;
use App\Models\Specialization;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UniversityController extends Controller
{
    public function __construct()
    {
        //
    }

    // Middleware будет применен через маршруты

    /**
     * Show university dashboard.
     */
    public function dashboard()
    {
        $user = auth()->user();

        $stats = [
            'internships' => [
                'total' => InternshipApplication::where('university_representative_id', $user->id)->count(),
                'pending' => InternshipApplication::where('university_representative_id', $user->id)->where('status', 'pending')->count(),
                'approved' => InternshipApplication::where('university_representative_id', $user->id)->where('status', 'approved')->count(),
                'in_progress' => InternshipApplication::where('university_representative_id', $user->id)->where('status', 'in_progress')->count(),
                'completed' => InternshipApplication::where('university_representative_id', $user->id)->where('status', 'completed')->count(),
                'rejected' => InternshipApplication::where('university_representative_id', $user->id)->where('status', 'rejected')->count(),
            ],
            'available_vacancies' => [
                'total' => Vacancy::where('status', 'published')->count(),
                'internships' => Vacancy::where('status', 'published')->where('employment_type', 'internship')->count(),
            ],
        ];

        $recentInternships = InternshipApplication::where('university_representative_id', $user->id)
            ->with(['vacancy.company'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $availableInternships = Vacancy::where('status', 'published')
            ->where('employment_type', 'internship')
            ->with(['company', 'specialization'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('university.dashboard', compact('stats', 'recentInternships', 'availableInternships'));
    }

    /**
     * Show internships list.
     */
    public function internships(Request $request)
    {
        $user = auth()->user();

        $query = InternshipApplication::where('university_representative_id', $user->id)
            ->with(['vacancy.company', 'vacancy.specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('vacancy_id') && $request->vacancy_id !== '') {
            $query->where('vacancy_id', $request->vacancy_id);
        }

        $internships = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('university.internships', compact('internships'));
    }

    /**
     * Show create internship form.
     */
    public function createInternship()
    {
        $availableVacancies = Vacancy::where('status', 'published')
            ->where('employment_type', 'internship')
            ->with(['company', 'specialization'])
            ->get();

        return view('university.internship.create', compact('availableVacancies'));
    }

    /**
     * Store new internship application.
     */
    public function storeInternship(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'vacancy_id' => 'required|exists:vacancies,id',
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_phone' => 'required|string|max:20',
            'student_course' => 'required|string|max:100',
            'student_specialization' => 'required|string|max:255',
            'university_name' => 'required|string|max:255',
            'motivation_letter' => 'required|string',
            'resume_file' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB max
        ]);

        // Проверяем, что вакансия доступна для стажировки
        $vacancy = Vacancy::findOrFail($request->vacancy_id);
        if ($vacancy->status !== 'published' || $vacancy->employment_type !== 'internship') {
            return redirect()->back()->with('error', 'Выбранная вакансия недоступна для стажировки.');
        }

        // Загрузка файла резюме
        $resumePath = $request->file('resume_file')->store('resumes', 'public');

        $internship = InternshipApplication::create([
            'vacancy_id' => $request->vacancy_id,
            'university_representative_id' => $user->id,
            'student_name' => $request->student_name,
            'student_email' => $request->student_email,
            'student_phone' => $request->student_phone,
            'student_course' => $request->student_course,
            'student_specialization' => $request->student_specialization,
            'university_name' => $request->university_name,
            'motivation_letter' => $request->motivation_letter,
            'resume_file_path' => $resumePath,
            'status' => 'approved',
        ]);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internship)
            ->log('Создана заявка на стажировку: ' . $internship->student_name . ' для вакансии ' . $vacancy->title);

        return redirect()->route('university.internships')->with('success', 'Заявка на стажировку создана и отправлена на рассмотрение.');
    }

    /**
     * Show internship details.
     */
    public function showInternship(InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка принадлежит пользователю
        if ($internship->university_representative_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        $internship->load(['vacancy.company', 'vacancy.specialization']);
        return view('university.internship.show', compact('internship'));
    }

    /**
     * Show edit internship form.
     */
    public function editInternship(InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка принадлежит пользователю
        if ($internship->university_representative_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно редактировать только если статус pending
        if ($internship->status !== 'pending') {
            return redirect()->back()->with('error', 'Заявку можно редактировать только в статусе "На рассмотрении".');
        }

        $availableVacancies = Vacancy::where('status', 'published')
            ->where('employment_type', 'internship')
            ->with(['company', 'specialization'])
            ->get();

        return view('university.internship.edit', compact('internship', 'availableVacancies'));
    }

    /**
     * Update internship application.
     */
    public function updateInternship(Request $request, InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка принадлежит пользователю
        if ($internship->university_representative_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно редактировать только если статус pending
        if ($internship->status !== 'pending') {
            return redirect()->back()->with('error', 'Заявку можно редактировать только в статусе "На рассмотрении".');
        }

        $request->validate([
            'vacancy_id' => 'required|exists:vacancies,id',
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_phone' => 'required|string|max:20',
            'student_course' => 'required|string|max:100',
            'student_specialization' => 'required|string|max:255',
            'university_name' => 'required|string|max:255',
            'motivation_letter' => 'required|string',
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // 10MB max
        ]);

        // Проверяем, что вакансия доступна для стажировки
        $vacancy = Vacancy::findOrFail($request->vacancy_id);
        if ($vacancy->status !== 'published' || $vacancy->employment_type !== 'internship') {
            return redirect()->back()->with('error', 'Выбранная вакансия недоступна для стажировки.');
        }

        $updateData = [
            'vacancy_id' => $request->vacancy_id,
            'student_name' => $request->student_name,
            'student_email' => $request->student_email,
            'student_phone' => $request->student_phone,
            'student_course' => $request->student_course,
            'student_specialization' => $request->student_specialization,
            'university_name' => $request->university_name,
            'motivation_letter' => $request->motivation_letter,
        ];

        // Обновляем файл резюме, если загружен новый
        if ($request->hasFile('resume_file')) {
            // Удаляем старый файл
            if ($internship->resume_file_path) {
                \Storage::disk('public')->delete($internship->resume_file_path);
            }
            
            $updateData['resume_file_path'] = $request->file('resume_file')->store('resumes', 'public');
        }

        $internship->update($updateData);

        // Логирование
        activity()
            ->causedBy($user)
            ->performedOn($internship)
            ->log('Обновлена заявка на стажировку: ' . $internship->student_name);

        return redirect()->route('university.internships')->with('success', 'Заявка на стажировку обновлена.');
    }

    /**
     * Delete internship application.
     */
    public function deleteInternship(InternshipApplication $internship)
    {
        $user = auth()->user();
        
        // Проверяем, что заявка принадлежит пользователю
        if ($internship->university_representative_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно удалять только если статус pending
        if ($internship->status !== 'pending') {
            return redirect()->back()->with('error', 'Заявку можно удалить только в статусе "На рассмотрении".');
        }

        $studentName = $internship->student_name;
        
        // Удаляем файл резюме
        if ($internship->resume_file_path) {
            \Storage::disk('public')->delete($internship->resume_file_path);
        }
        
        $internship->delete();

        // Логирование
        activity()
            ->causedBy($user)
            ->log('Удалена заявка на стажировку: ' . $studentName);

        return redirect()->route('university.internships')->with('success', 'Заявка на стажировку удалена.');
    }

    // ==================== NEW INTERNSHIP REQUESTS ====================

    /**
     * Show internship requests list (new architecture).
     */
    public function requests(Request $request)
    {
        $user = auth()->user();

        $query = InternshipRequest::where('university_id', $user->id)
            ->with(['company', 'items.specialization']);

        // Фильтрация
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('company_id') && $request->company_id !== '') {
            $query->where('company_id', $request->company_id);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(15);

        // Статистика
        $stats = [
            'total' => InternshipRequest::where('university_id', $user->id)->count(),
            'pending' => InternshipRequest::where('university_id', $user->id)->where('status', 'pending')->count(),
            'approved' => InternshipRequest::where('university_id', $user->id)->where('status', 'approved')->count(),
            'rejected' => InternshipRequest::where('university_id', $user->id)->where('status', 'rejected')->count(),
        ];

        $companies = Company::where('status', 'approved')->orderBy('name')->get();

        return view('university.requests.index', compact('requests', 'stats', 'companies'));
    }

    /**
     * Show create internship request form.
     */
    public function createRequest()
    {
        $companies = Company::where('status', 'approved')->orderBy('name')->get();
        $specializations = Specialization::orderBy('name')->get();

        return view('university.requests.create', compact('companies', 'specializations'));
    }

    /**
     * Store new internship request.
     */
    public function storeRequest(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'company_id' => 'required|exists:companies,id',
            
            // Массив направлений
            'items' => 'required|array|min:1',
            'items.*.specialization_id' => 'required|exists:specializations,id',
            'items.*.course' => 'required|string|max:100',
            'items.*.start_date' => 'required|date',
            'items.*.end_date' => 'required|date|after:items.*.start_date',
            'items.*.students_planned' => 'required|integer|min:1',
            
            // Опциональная бронь
            'items.*.reserved_company_name' => 'nullable|string|max:255',
            'items.*.reserved_students_count' => 'nullable|integer|min:1',
            'items.*.reserved_contact_person' => 'nullable|string|max:255',
            'items.*.reserved_contact_phone' => 'nullable|string|max:20',
            'items.*.reserved_contact_email' => 'nullable|email|max:255',
        ]);

        DB::transaction(function () use ($validated, $user) {
            // Создаём основную заявку
            $internshipRequest = InternshipRequest::create([
                'university_id' => $user->id,
                'university_name' => $validated['university_name'],
                'contact_person' => $validated['contact_person'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'company_id' => $validated['company_id'],
                'status' => 'approved',
            ]);

            // Создаём направления (items)
            foreach ($validated['items'] as $itemData) {
                InternshipRequestItem::create([
                    'internship_request_id' => $internshipRequest->id,
                    'specialization_id' => $itemData['specialization_id'],
                    'course' => $itemData['course'],
                    'start_date' => $itemData['start_date'],
                    'end_date' => $itemData['end_date'],
                    'students_planned' => $itemData['students_planned'],
                    'reserved_company_name' => $itemData['reserved_company_name'] ?? null,
                    'reserved_students_count' => $itemData['reserved_students_count'] ?? null,
                    'reserved_contact_person' => $itemData['reserved_contact_person'] ?? null,
                    'reserved_contact_phone' => $itemData['reserved_contact_phone'] ?? null,
                    'reserved_contact_email' => $itemData['reserved_contact_email'] ?? null,
                ]);
            }

            // Логирование
            activity()
                ->causedBy($user)
                ->performedOn($internshipRequest)
                ->log('Создана заявка на стажировку для компании: ' . $internshipRequest->company->name);
        });

        return redirect()->route('university.requests')->with('success', 'Заявка на стажировку успешно создана и отправлена на рассмотрение.');
    }

    /**
     * Show internship request details.
     */
    public function showRequest(InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->university_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        $internshipRequest->load(['company', 'items.specialization', 'processor']);

        return view('university.requests.show', compact('internshipRequest'));
    }

    /**
     * Show edit internship request form.
     */
    public function editRequest(InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->university_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно редактировать только pending заявки
        if ($internshipRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Можно редактировать только заявки со статусом "На рассмотрении".');
        }

        $companies = Company::where('status', 'approved')->orderBy('name')->get();
        $specializations = Specialization::orderBy('name')->get();
        $internshipRequest->load(['items.specialization']);

        return view('university.requests.edit', compact('internshipRequest', 'companies', 'specializations'));
    }

    /**
     * Update internship request.
     */
    public function updateRequest(Request $request, InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->university_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно редактировать только pending заявки
        if ($internshipRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Можно редактировать только заявки со статусом "На рассмотрении".');
        }

        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'company_id' => 'required|exists:companies,id',
            
            // Массив направлений
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|exists:internship_request_items,id',
            'items.*.specialization_id' => 'required|exists:specializations,id',
            'items.*.course' => 'required|string|max:100',
            'items.*.start_date' => 'required|date',
            'items.*.end_date' => 'required|date|after:items.*.start_date',
            'items.*.students_planned' => 'required|integer|min:1',
            
            // Опциональная бронь
            'items.*.reserved_company_name' => 'nullable|string|max:255',
            'items.*.reserved_students_count' => 'nullable|integer|min:1',
            'items.*.reserved_contact_person' => 'nullable|string|max:255',
            'items.*.reserved_contact_phone' => 'nullable|string|max:20',
            'items.*.reserved_contact_email' => 'nullable|email|max:255',
        ]);

        DB::transaction(function () use ($validated, $internshipRequest) {
            // Обновляем основную заявку
            $internshipRequest->update([
                'university_name' => $validated['university_name'],
                'contact_person' => $validated['contact_person'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'company_id' => $validated['company_id'],
            ]);

            // Удаляем старые items
            $internshipRequest->items()->delete();

            // Создаём новые items
            foreach ($validated['items'] as $itemData) {
                InternshipRequestItem::create([
                    'internship_request_id' => $internshipRequest->id,
                    'specialization_id' => $itemData['specialization_id'],
                    'course' => $itemData['course'],
                    'start_date' => $itemData['start_date'],
                    'end_date' => $itemData['end_date'],
                    'students_planned' => $itemData['students_planned'],
                    'reserved_company_name' => $itemData['reserved_company_name'] ?? null,
                    'reserved_students_count' => $itemData['reserved_students_count'] ?? null,
                    'reserved_contact_person' => $itemData['reserved_contact_person'] ?? null,
                    'reserved_contact_phone' => $itemData['reserved_contact_phone'] ?? null,
                    'reserved_contact_email' => $itemData['reserved_contact_email'] ?? null,
                ]);
            }
        });

        return redirect()->route('university.requests')->with('success', 'Заявка успешно обновлена.');
    }

    /**
     * Delete internship request.
     */
    public function deleteRequest(InternshipRequest $internshipRequest)
    {
        $user = auth()->user();
        
        // Проверяем доступ
        if ($internshipRequest->university_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        // Можно удалять только pending заявки
        if ($internshipRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Можно удалять только заявки со статусом "На рассмотрении".');
        }

        $companyName = $internshipRequest->company->name;
        $internshipRequest->delete(); // Cascade удалит items

        activity()
            ->causedBy($user)
            ->log('Удалена заявка на стажировку для компании: ' . $companyName);

        return redirect()->route('university.requests')->with('success', 'Заявка успешно удалена.');
    }
}
