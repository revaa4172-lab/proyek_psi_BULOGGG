<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Sistem Traceability Beras BULOG Parepare</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Navigation -->
        @include('partials.sidebar-admin')

        <!-- Main Content Wrapper -->
        <main class="app-main flex-grow-1">
            <!-- Mobile Top Navbar -->
            <div class="d-lg-none bg-primary text-white p-3 d-flex justify-content-between align-items-center shadow-sm">
                <div class="bg-white rounded-2 px-2 py-1 d-inline-block">
                    <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" style="height: 36px; width: auto; display: block;">
                </div>
                <button class="btn btn-outline-light btn-sm" id="sidebarToggleBtn" type="button">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </div>

            <!-- Page Header Area -->
            <header class="main-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="breadcrumb-label">Perum BULOG / Parepare</div>
                        <h1 class="page-title">@yield('page_title', 'Dashboard Admin BULOG')</h1>
                        <p class="page-subtitle">@yield('page_subtitle', 'Ringkasan aktivitas pengajuan dan distribusi beras')</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @yield('header_actions')
                    </div>
                </div>
            </header>

            <!-- Main Page Body -->
            <section class="main-body">
                @include('partials.alerts')
                @yield('content')
            </section>
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function() {
            document.getElementById('appSidebar')?.classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>

