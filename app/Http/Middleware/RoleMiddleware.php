<?php

namespace App\Http\Middleware;

use App\Models\LogAkses;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Middleware RBAC Dinamis berbasis database (peran, hak_akses, peran_hak_akses)
     * dengan pencatatan otomatis ke tabel log_akses setiap terjadi HTTP 403 Forbidden.
     */
    public function handle(Request $request, Closure $next, ?string $parameter = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses sistem.');
        }

        $user = Auth::user();

        // Pastikan status akun aktif
        if (!$user->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda berstatus Nonaktif. Silakan hubungi Admin Perum BULOG Parepare.');
        }

        // Pemeriksaan hak akses dinamis dari database RBAC
        if (!empty($parameter)) {
            $diizinkan = false;

            // Mendukung pengecekan berdasarkan kode hak akses (mengandung titik, mis. admin.dashboard)
            // maupun pengecekan peran umum (Admin / Agen)
            if (str_contains($parameter, '.')) {
                $diizinkan = $user->memilikiHakAkses($parameter);
            } else {
                $peranDiizinkan = array_map('strtolower', explode('|', $parameter));
                $peranUser = strtolower((string) $user->peran);
                $kodePeranUser = strtolower((string) ($user->peranRelasi->kode_peran ?? ''));
                $diizinkan = in_array($peranUser, $peranDiizinkan, true)
                    || in_array($kodePeranUser, $peranDiizinkan, true);
            }

            if (!$diizinkan) {
                LogAkses::create([
                    'id_pengguna' => $user->id_pengguna,
                    'username' => $user->username,
                    'peran_pengguna' => $user->peran,
                    'url_tujuan' => '/' . ltrim($request->path(), '/'),
                    'metode_http' => $request->method(),
                    'kode_hak_akses' => $parameter,
                    'kode_status_http' => 403,
                    'status_akses' => 'Ditolak',
                    'keterangan' => "Penolakan akses ilegal (HTTP 403 Forbidden): Akun '{$user->username}' (Peran: {$user->peran}) mencoba mengakses '/" . ltrim($request->path(), '/') . "' tanpa izin hak akses '{$parameter}'.",
                    'alamat_ip' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                    'waktu_akses' => now(),
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akses ditolak (403 Forbidden). Anda tidak memiliki izin untuk mengakses fitur ini.',
                        'kode_hak_akses' => $parameter,
                    ], 403);
                }

                return response()->view('errors.403', [
                    'kode_hak_akses' => $parameter,
                    'url_tujuan' => '/' . ltrim($request->path(), '/'),
                    'pengguna' => $user,
                ], 403);
            }
        }

        return $next($request);
    }
}
