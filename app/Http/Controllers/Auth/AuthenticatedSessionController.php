<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Initialize login attempts
        if (!session()->has('login_attempts')) {
            session(['login_attempts' => 0]);
        }

        try {
            $request->authenticate();

            // SUCCESS → reset attempts
            session(['login_attempts' => 0]);

            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/student/dashboard');

        } catch (ValidationException $e) {

            // FAILED LOGIN → increment attempts ONLY for auth failures
            session([
                'login_attempts' => session('login_attempts') + 1
            ]);

            throw $e;
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}