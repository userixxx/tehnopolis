<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        // Если пользователь авторизован, редиректим в нужную панель
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isHr()) {
                return redirect()->route('hr.dashboard');
            } elseif ($user->isUniversity()) {
                return redirect()->route('university.dashboard');
            } elseif ($user->isApplicant()) {
                return redirect()->route('applicant.dashboard');
            }
        }
        
        return view('home');
    }
}
