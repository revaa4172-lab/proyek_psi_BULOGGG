<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Login') - Sistem Informasi Traceability Distribusi Beras BULOG Parepare</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        .auth-container {
            min-height: 100vh;
            width: 100%;
            max-width: 100vw;
            display: flex;
            flex-direction: row;
            overflow-x: hidden;
        }
        .auth-banner {
            flex: 1.1;
            min-width: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(185, 208, 247, 0.88) 0%, rgba(115, 160, 249, 0.82) 100%),
                        url('{{ asset('assets/images/login-mockup.png') }}') no-repeat center center / cover;
            color: #ffffff;
            padding: 40px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .auth-form-side {
            flex: 0.9;
            min-width: 0;
            width: 100%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        .auth-heading {
            font-size: 28px;
            line-height: 1.25;
        }
        .form-floating-custom {
            position: relative;
            width: 100%;
        }
        .form-floating-custom .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
            pointer-events: none;
            z-index: 2;
        }
        .form-floating-custom .form-control {
            width: 100%;
            padding-left: 46px !important;
            padding-right: 16px;
            height: 52px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: #f1f5f9;
            font-size: 14px;
        }
        .form-floating-custom .form-control.has-password-toggle {
            padding-right: 48px !important;
        }
        .form-floating-custom .form-control.has-password-toggle::-ms-reveal,
        .form-floating-custom .form-control.has-password-toggle::-ms-clear {
            display: none;
        }
        .form-floating-custom .password-toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            padding: 0;
            border: none;
            background: transparent;
            color: #94a3b8;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
            z-index: 3;
            transition: color 0.15s ease, background-color 0.15s ease;
        }
        .form-floating-custom .password-toggle-btn:hover {
            color: #475569;
            background-color: rgba(148, 163, 184, 0.12);
        }
        .form-floating-custom .password-toggle-btn:focus-visible {
            outline: 2px solid var(--bulog-blue);
            outline-offset: 1px;
        }
        .form-floating-custom .form-control:focus {
            background-color: #ffffff;
            border-color: var(--bulog-blue);
            box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.15);
        }
        .auth-badge-box {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        @media (max-width: 991.98px) {
            .auth-container {
                flex-direction: column;
            }
            .auth-banner {
                display: none !important;
            }
            .auth-form-side {
                flex: 1 1 100%;
                width: 100%;
                max-width: 100%;
                min-height: 100vh;
                padding: 28px 20px !important;
            }
            .auth-card {
                width: 100%;
                max-width: 440px;
            }
        }
        @media (max-width: 768px) {
            .auth-form-side {
                padding: 24px 16px !important;
                align-items: center;
            }
            .auth-heading {
                font-size: 24px;
            }
            .form-floating-custom .form-control {
                height: 48px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    @yield('content')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

