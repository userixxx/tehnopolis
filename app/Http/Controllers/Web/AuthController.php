<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Проверяем статус пользователя
            if ($user->isRejected()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ваш аккаунт был отклонен. Причина: ' . ($user->rejection_reason ?: 'не указана'),
                ]);
            }

            if ($user->isPending()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ваш аккаунт ожидает одобрения администратора.',
                ]);
            }

            // Перенаправляем в зависимости от роли
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->isHr()) {
                return redirect()->intended(route('hr.dashboard'));
            } elseif ($user->isUniversity()) {
                return redirect()->intended(route('university.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        throw ValidationException::withMessages([
            'email' => 'Неверные учетные данные.',
        ]);
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:hr,university',
            'company_name' => 'required_if:role,hr|string|max:255',
            'company_inn' => 'required_if:role,hr|string|max:20',
            'company_description' => 'nullable|string',
        ]);

        $company = null;
        if ($request->role === 'hr') {
            // Создаем новую компанию для HR
            $company = \App\Models\Company::create([
                'name' => $request->company_name,
                'inn' => $request->company_inn,
                'description' => $request->company_description,
                'contact_person' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'platform_id' => \App\Models\Platform::first()->id, // Привязываем к первой площадке
                'status' => 'pending', // Компания ожидает одобрения
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'company_id' => $company ? $company->id : null,
        ]);

        // Не логиним пользователя автоматически - он должен быть одобрен
        return redirect()->route('login')->with('success', 'Регистрация прошла успешно! Ваша заявка отправлена на рассмотрение администратору. После одобрения вы сможете войти в систему.');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы успешно вышли из системы.');
    }
}
