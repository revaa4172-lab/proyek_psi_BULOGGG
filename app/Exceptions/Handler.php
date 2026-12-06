<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Di Laravel 9, TokenMismatchException dikonversi ke HttpException(419) sebelum renderable dipanggil.
        $this->renderable(function (HttpExceptionInterface $e, $request) {
            if ($e->getStatusCode() !== 419 && !($e->getPrevious() instanceof TokenMismatchException)) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi halaman telah kedaluwarsa. Silakan muat ulang halaman.',
                ], 419);
            }

            if ($request->is('logout') || $request->routeIs('logout')) {
                if (Auth::check()) {
                    Auth::logout();
                }
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return redirect()->route('login')
                    ->with('success', 'Anda telah berhasil keluar dari sistem.');
            }

            if ($request->is('login') || $request->routeIs('login.attempt')) {
                return redirect()->route('login')
                    ->with('error', 'Sesi halaman telah diperbarui. Silakan masukkan kredensial Anda kembali.');
            }

            return redirect()->back()
                ->withInput($request->except('password', '_token'))
                ->with('error', 'Sesi formulir telah kedaluwarsa. Silakan coba kirim ulang.');
        });
    }
}
