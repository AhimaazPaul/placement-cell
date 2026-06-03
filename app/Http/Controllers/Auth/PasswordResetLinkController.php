<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Show forgot password page
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send reset link email
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        // SUCCESS CASE
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Reset link sent! Please check your email.');
        }

        // FAILURE CASE
        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'We could not find a user with that email address.'
            ]);
    }
}