<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantController extends Controller
{
    /**
     * Show applicant dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Получаем все заявки по email пользователя
        $applications = Application::where('email', $user->email)
            ->with(['vacancy.company', 'vacancy.specialization'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Статистика
        $stats = [
            'total' => $applications->count(),
            'new' => $applications->where('status', 'new')->count(),
            'reviewed' => $applications->where('status', 'reviewed')->count(),
            'accepted' => $applications->where('status', 'accepted')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];
        
        return view('applicant.dashboard', compact('applications', 'stats'));
    }

    /**
     * Show my applications.
     */
    public function myApplications(Request $request)
    {
        $user = Auth::user();
        
        $query = Application::where('email', $user->email)
            ->with(['vacancy.company', 'vacancy.specialization', 'jobOffer']);
        
        // Фильтрация по статусу
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Сортировка
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $applications = $query->orderBy($sortBy, $sortOrder)->paginate(10);
        
        return view('applicant.applications', compact('applications'));
    }
}

