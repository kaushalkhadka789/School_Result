<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        $requestedRole = $request->string('login_role')->toString();

        if ($requestedRole === 'admin' && $user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        if ($requestedRole === 'teacher' && $user && method_exists($user, 'isTeacher') && $user->isTeacher()) {
            return redirect()->intended(route('teacher.dashboard', absolute: false));
        }

        if ($requestedRole === 'student' && $user && method_exists($user, 'isStudent') && $user->isStudent()) {
            return redirect()->intended(route('student.dashboard', absolute: false));
        }

        // Fallback to actual role
        if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }
        if ($user && method_exists($user, 'isTeacher') && $user->isTeacher()) {
            return redirect()->intended(route('teacher.dashboard', absolute: false));
        }
        if ($user && method_exists($user, 'isStudent') && $user->isStudent()) {
            return redirect()->intended(route('student.dashboard', absolute: false));
        }

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
