<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->routeTujuanUtama());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = $request->input('login');
        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());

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

            if (!$user->isAktif()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akun Anda berstatus Nonaktif. Silakan hubungi Petugas Perum BULOG Parepare.',
                ])->withInput($request->only('login'));
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $user->resetCacheHakAkses();

            $targetRoute = $user->routeTujuanUtama();
            $salam = $user->isAdmin()
                ? 'Selamat datang kembali, ' . $user->nama_lengkap . '.'
                : 'Selamat datang kembali di Portal Agen, ' . $user->nama_lengkap . '.';

            return redirect()->intended(route($targetRoute))->with('success', $salam);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Username atau kata sandi yang Anda masukkan salah.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
