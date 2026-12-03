<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isAgent()) {
                return redirect()->route('agent.dashboard');
            }
        }

        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $request->input('login');
        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());

        // Check if user has exceeded maximum login attempts (5 attempts, 60-second lock)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam ' . $seconds . ' detik demi keamanan akun.',
            ])->withInput($request->only('login'));
        }

        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authAttempt = [
            $loginType => $loginInput,
            'password' => $request->input('password'),
        ];

        $remember = $request->filled('remember');

        if (Auth::attempt($authAttempt, $remember)) {
            $user = Auth::user();

            // Verify account status
            if (isset($user->is_active) && !$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akun Anda dinonaktifkan. Silakan hubungi Petugas BULOG Parepare.',
                ])->withInput($request->only('login'));
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // Redirect strictly according to role
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, Petugas BULOG ' . $user->name . '.');
            } elseif ($user->isAgent()) {
                return redirect()->intended(route('agent.dashboard'))
                    ->with('success', 'Selamat datang kembali di Portal Agen, ' . $user->name . '.');
            }

            return redirect()->intended('/')->with('success', 'Login berhasil.');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Username atau password yang Anda masukkan salah.',
        ])->withInput($request->only('login'));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
