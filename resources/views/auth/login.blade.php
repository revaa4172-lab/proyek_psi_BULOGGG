@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <!-- Left Banner (hanya tampil di desktop >= 992px) -->
    <div class="auth-banner d-none d-lg-flex flex-column justify-content-between">
        <!-- Background Overlay jika ada -->
        <div class="auth-banner-content flex-grow-1 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <img src="{{ asset('assets/images/bulog-logo.png') }}?v=2" alt="Perum BULOG" style="height: 78px; width: auto; object-fit: contain; background: transparent;">
                </div>
                
                <div style="margin-top: 40px; max-width: 520px;">
                    <p class="text-white-50 fs-6 mb-1">Selamat Datang di</p>
                    <h1 class="display-6 fw-bold text-white mb-2" style="line-height: 1.25; font-size: 2.2rem;">
                        Sistem Informasi Traceability Distribusi Beras
                    </h1>
                    <p class="lead text-white-50 fs-6">
                        Perum BULOG Parepare Kepada Agen/Toko Resmi
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <div class="row g-3 mb-4" style="max-width: 560px;">
                    <div class="col-sm-6">
                        <div class="auth-badge-box d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(5px);">
                            <div class="rounded-circle bg-white text-primary p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0" style="font-size: 14px;">Transparansi</h6>
                                <small class="text-white-50" style="font-size: 11px;">Setiap tahap distribusi tercatat dengan jelas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="auth-badge-box d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(5px);">
                            <div class="rounded-circle bg-white text-primary p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-diagram-3 fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0" style="font-size: 14px;">Traceability</h6>
                                <small class="text-white-50" style="font-size: 11px;">Menelusuri riwayat beras dari hulu hingga hilir</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-white-50 small border-top border-white-50 pt-3">
                    <strong class="text-white d-block">BULOG</strong>
                    Untuk Ketahanan Pangan Indonesia
                </div>
            </div>
        </div>
    </div>

    <!-- Right Login Form Side -->
    <div class="auth-form-side d-flex align-items-center justify-content-center p-3 p-sm-4">
        <div class="auth-card w-100">
            <!-- Mobile Brand Logo -->
            <div class="d-lg-none text-center mb-4">
                <img src="{{ asset('assets/images/bulog-logo.png') }}?v=2" alt="Perum BULOG" class="img-fluid" style="height: 64px; width: auto; object-fit: contain; background: transparent;">
            </div>

            <div class="text-center mb-4">
                <h2 class="fw-bolder text-dark mb-1 auth-heading">Login ke Akun Anda</h2>
                <p class="text-muted small mb-0">Masukkan kredensial akun Anda untuk mengakses sistem</p>
            </div>

            <!-- Flash alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->has('login'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first('login') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="login" class="form-label fw-bold text-dark small">Username</label>
                    <div class="form-floating-custom position-relative">
                        <i class="bi bi-person input-icon text-muted"></i>
                        <input type="text" 
                               name="login" 
                               id="login" 
                               class="form-control @error('login') is-invalid @enderror" 
                               value="{{ old('login') }}" 
                               placeholder="Masukkan Username" 
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label fw-bold text-dark small mb-0">Password</label>
                    </div>
                    <div class="form-floating-custom position-relative">
                        <i class="bi bi-lock input-icon text-muted"></i>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control has-password-toggle @error('password') is-invalid @enderror" 
                               placeholder="Masukkan Password" 
                               required>
                        <button type="button"
                                id="togglePassword"
                                class="password-toggle-btn"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                title="Tampilkan password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-bulog-primary justify-content-center py-3 fs-6">
                        Login
                    </button>
                </div>
            </form>

            <div class="d-grid mt-2">
                <a href="{{ url('/') }}" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-2 py-2 rounded-3 fw-medium small">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <div class="text-center text-muted small mt-4">
                <span class="d-block">&copy; {{ date('Y') }} Perum BULOG Kantor Cabang Parepare.</span>
                <span>Sistem Informasi Traceability Distribusi Beras.</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePassword');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        if (passwordInput && toggleBtn && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                toggleIcon.classList.toggle('bi-eye', !isHidden);
                toggleIcon.classList.toggle('bi-eye-slash', isHidden);

                const label = isHidden ? 'Sembunyikan password' : 'Tampilkan password';
                toggleBtn.setAttribute('aria-label', label);
                toggleBtn.setAttribute('title', label);
                toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            });
        }
    });
</script>
@endpush