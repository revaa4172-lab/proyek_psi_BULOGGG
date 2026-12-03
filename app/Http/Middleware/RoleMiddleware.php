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
    public function handle(Request $request, Closure $next, ...$parameters)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses sistem.');
        }

        $user = Auth::user();
        // Muat ulang data pengguna & reset cache agar perubahan peran/peran_hak_akses langsung berlaku
        $user->refresh();
        $user->resetCacheHakAkses();

        // Pastikan status akun aktif
        if (!$user->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda berstatus Nonaktif. Silakan hubungi Admin Perum BULOG Parepare.');
        }

        // Gabungkan parameter (mendukung rbac:a,b maupun rbac:a|b)
        $parameterList = [];
        foreach ($parameters as $param) {
            foreach (explode('|', (string) $param) as $piece) {
                $piece = trim($piece);
                if ($piece !== '') {
                    $parameterList[] = $piece;
                }
            }
        }

        if (!empty($parameterList)) {
            $diizinkan = false;

            foreach ($parameterList as $item) {
                if (str_contains($item, '.')) {
                    if ($user->memilikiHakAkses($item)) {
                        $diizinkan = true;
                        break;
                    }
                } else {
                    $targetRole = strtolower($item);
                    $peranUser = strtolower((string) $user->peran);
                    $kodePeranUser = strtolower((string) ($user->peranRelasi->kode_peran ?? ''));
                    if ($peranUser === $targetRole || $kodePeranUser === $targetRole) {
                        $diizinkan = true;
                        break;
                    }
                }
            }

            if (!$diizinkan) {
                $kodeDiperlukan = implode(' | ', $parameterList);

                LogAkses::create([
                    'id_pengguna' => $user->id_pengguna,
                    'username' => $user->username,
                    'peran_pengguna' => $user->peran,
                    'url_tujuan' => '/' . ltrim($request->path(), '/'),
                    'metode_http' => $request->method(),
                    'kode_hak_akses' => $kodeDiperlukan,
                    'kode_status_http' => 403,
                    'status_akses' => 'Ditolak',
                    'keterangan' => "Penolakan akses ilegal (HTTP 403 Forbidden): Akun '{$user->username}' (Peran: {$user->peran}) mencoba mengakses '/" . ltrim($request->path(), '/') . "' tanpa izin hak akses '{$kodeDiperlukan}'.",
                    'alamat_ip' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                    'waktu_akses' => now(),
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akses ditolak (403 Forbidden). Anda tidak memiliki izin untuk mengakses fitur ini.',
                        'kode_hak_akses' => $kodeDiperlukan,
                    ], 403);
                }

                return response()->view('errors.403', [
                    'kode_hak_akses' => $kodeDiperlukan,
                    'url_tujuan' => '/' . ltrim($request->path(), '/'),
                    'pengguna' => $user,
                ], 403);
            }
        }

        return $next($request);
    }
}
