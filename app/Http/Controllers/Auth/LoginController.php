<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Only accounts explicitly marked as administrators may sign in here.
        // $credentials['is_admin'] = true;

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = $request->user();

            if ($user->is_admin) {
                return redirect()->intended(route('dashboard'));
            }

            if ($user->isStudent() && $user->student->status === 'active') {
                return redirect()->route('portal.dashboard');
            }

            // Account without authorization
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'This account has no access.',
            ])->onlyInput('email');

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'These credentials do not match an administrator account.',
            ])
            ->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have been logged out.');
    }
}
