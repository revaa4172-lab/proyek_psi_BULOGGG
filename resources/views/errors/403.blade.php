<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak - Sistem Traceability Perum BULOG Parepare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-403 {
            max-width: 560px;
            border-radius: 18px;
            border: none;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        }
    </style>
</head>
<body class="p-3">
    <div class="card card-403 w-100">
        <div class="card-body p-4 p-md-5 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mb-3" style="width: 84px; height: 84px;">
                <i class="bi bi-shield-lock-fill" style="font-size: 2.6rem;"></i>
            </div>
            <span class="badge bg-danger px-3 py-2 rounded-pill mb-2">HTTP 403 FORBIDDEN</span>
            <h2 class="fw-bold text-dark mb-2">Akses Ditolak oleh Sistem RBAC</h2>
            <p class="text-muted mb-4">
                Maaf, akun Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan aksi pada URL yang diminta.
                Kejadian ini telah dicatat secara otomatis pada <strong>Log Audit Keamanan (log_akses)</strong>.
            </p>

            <div class="bg-light rounded-3 p-3 text-start small mb-4 border">
                <div class="mb-1"><strong>Pengguna:</strong> {{ isset($pengguna) ? $pengguna->username . ' (' . $pengguna->peran . ')' : (auth()->check() ? auth()->user()->username . ' (' . auth()->user()->peran . ')' : '-') }}</div>
                <div class="mb-1"><strong>URL Tujuan:</strong> <code>{{ $url_tujuan ?? request()->getRequestUri() }}</code></div>
                @if(!empty($kode_hak_akses))
                    <div class="mb-0"><strong>Hak Akses Diperlukan:</strong> <code>{{ $kode_hak_akses }}</code></div>
                @endif
            </div>

            <div class="d-flex justify-content-center gap-2 flex-wrap">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary px-4">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard Admin
                    </a>
                @elseif(auth()->check() && auth()->user()->isAgent())
                    <a href="{{ route('agent.dashboard') }}" class="btn btn-primary px-4">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard Agen
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Kembali ke Halaman Login
                    </a>
                @endif
                <button type="button" onclick="history.back()" class="btn btn-outline-secondary px-3">
                    <i class="bi bi-arrow-left me-1"></i> Halaman Sebelumnya
                </button>
            </div>
        </div>
    </div>
</body>
</html>

