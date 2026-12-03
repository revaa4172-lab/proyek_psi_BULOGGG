@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <!-- Left Banner -->
    <div class="auth-banner d-flex flex-column justify-content-between" style="min-height: 100vh; padding: 40px; position: relative;">
        <!-- Background Overlay jika ada -->
        <div class="auth-banner-content flex-grow-1 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" style="height: 150px;">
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
    <div class="auth-form-side d-flex align-items-center justify-content-center p-4">
        <div class="auth-card w-100" style="max-width: 440px;">
            <!-- Mobile Brand Logo -->
            <div class="d-lg-none text-center mb-4">
                <img src="{{ asset('assets/images/bulog-logo.svg') }}" alt="Perum BULOG" style="height: 48px;">
            </div>

            <div class="text-center mb-4">
                <h2 class="fw-bolder text-dark mb-1" style="font-size: 28px;">Login ke Akun Anda</h2>
                <p class="text-muted small">Masukkan kredensial akun Anda untuk mengakses sistem</p>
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
                        <i class="bi bi-person input-icon position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" 
                               name="login" 
                               id="login" 
                               class="form-control ps-5 @error('login') is-invalid @enderror" 
                               value="{{ old('login') }}" 
                               placeholder="Masukkan Username" 
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label fw-bold text-dark small mb-0">Password</label>
                    </div>
                    <div class="form-floating-custom position-relative">
                        <i class="bi bi-lock input-icon position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control ps-5 @error('password') is-invalid @enderror" 
                               placeholder="Masukkan Password" 
                               required>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted small" for="remember">
                            Ingat saya
                        </label>
                    </div>
                    <a href="javascript:void(0);" onclick="alert('Silakan hubungi Administrator Perum BULOG Parepare untuk mereset kata sandi Anda.')" class="text-decoration-none small text-primary fw-medium">
                        Lupa Password?
                    </a>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-bulog-primary justify-content-center py-3 fs-6">
                        Login
                    </button>
                </div>
            </form>

            <div class="text-center text-muted small mt-4">
                <span class="d-block">&copy; {{ date('Y') }} Perum BULOG Kantor Cabang Parepare.</span>
                <span>Sistem Informasi Traceability Distribusi Beras.</span>
            </div>
        </div>
    </div>
</div>
@endsection