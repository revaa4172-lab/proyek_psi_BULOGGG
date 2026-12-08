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
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=3">
    @stack('styles')
</head>
<body>
    <!-- Backdrop Overlay untuk Mobile Drawer -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-shell">
        <!-- Sidebar Navigation -->
        @include('partials.sidebar-admin')

        <!-- Main Content Wrapper -->
        <main class="app-main">
            <!-- Mobile / Tablet Sticky Top Navbar -->
            <div class="d-lg-none mobile-topbar">
                <a href="{{ route(auth()->user()->routeTujuanUtama()) }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                    <img src="{{ asset('assets/images/bulog-logo.png') }}?v=2" alt="Perum BULOG" class="mobile-topbar-logo">
                    <span class="fw-bold small d-none d-sm-inline">BULOG Parepare</span>
                </a>
                <button class="btn btn-outline-light btn-sm d-inline-flex align-items-center gap-1 px-2 py-1" id="sidebarToggleBtn" type="button" aria-label="Buka Menu Navigasi">
                    <i class="bi bi-list fs-5"></i>
                    <span class="small fw-semibold">Menu</span>
                </button>
            </div>

            <!-- Page Header Area -->
            <header class="main-header">
                <div class="d-flex flex-wrap justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <div class="breadcrumb-label">Perum BULOG / Parepare</div>
                        <h1 class="page-title">@yield('page_title', 'Dashboard Admin BULOG')</h1>
                        <p class="page-subtitle">@yield('page_subtitle', 'Ringkasan aktivitas pengajuan dan distribusi beras')</p>
                    </div>
                    <div class="header-actions-wrap d-flex align-items-center gap-2">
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

    @include('partials.confirm-modal')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            function bukaSidebar() {
                sidebar?.classList.add('show');
                overlay?.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function tutupSidebar() {
                sidebar?.classList.remove('show');
                overlay?.classList.remove('show');
                document.body.style.overflow = '';
            }

            toggleBtn?.addEventListener('click', function () {
                if (sidebar?.classList.contains('show')) {
                    tutupSidebar();
                } else {
                    bukaSidebar();
                }
            });

            closeBtn?.addEventListener('click', tutupSidebar);
            overlay?.addEventListener('click', tutupSidebar);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    tutupSidebar();
                }
            });

            // Muat ulang jika halaman dibuka kembali dari cache browser (bfcache) agar token CSRF selalu segar
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });

            // Custom Confirmation Modal Global (Pengganti confirm() bawaan browser)
            const confirmOverlay = document.getElementById('customConfirmOverlay');
            const confirmTitleEl = document.getElementById('customConfirmTitle');
            const confirmMessageEl = document.getElementById('customConfirmMessage');
            const confirmCancelBtn = document.getElementById('customConfirmCancelBtn');
            const confirmProceedBtn = document.getElementById('customConfirmProceedBtn');
            let pendingConfirmForm = null;

            function tutupConfirmModal() {
                confirmOverlay?.classList.remove('is-open');
                confirmOverlay?.setAttribute('aria-hidden', 'true');
                pendingConfirmForm = null;
            }

            function bukaConfirmModal(form) {
                if (!confirmOverlay) return;
                pendingConfirmForm = form;
                const title = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
                const message = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                const targetName = form.dataset.confirmTarget || '';
                const proceedLabel = form.dataset.confirmProceed || 'Ya, Lanjutkan';

                if (confirmTitleEl) confirmTitleEl.textContent = title;
                if (confirmProceedBtn) confirmProceedBtn.textContent = proceedLabel;

                if (confirmMessageEl) {
                    confirmMessageEl.textContent = '';
                    if (targetName && message.includes('{target}')) {
                        const parts = message.split('{target}');
                        confirmMessageEl.appendChild(document.createTextNode(parts[0]));
                        const strong = document.createElement('strong');
                        strong.className = 'text-dark';
                        strong.textContent = targetName;
                        confirmMessageEl.appendChild(strong);
                        confirmMessageEl.appendChild(document.createTextNode(parts.slice(1).join('{target}')));
                    } else {
                        confirmMessageEl.textContent = message;
                    }
                }

                confirmOverlay.classList.add('is-open');
                confirmOverlay.setAttribute('aria-hidden', 'false');
                confirmCancelBtn?.focus();
            }

            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.classList.contains('js-confirm-form')) {
                    return;
                }
                if (form.dataset.confirmApproved === '1') {
                    form.dataset.confirmApproved = '';
                    return;
                }
                event.preventDefault();
                bukaConfirmModal(form);
            });

            confirmProceedBtn?.addEventListener('click', function () {
                if (pendingConfirmForm) {
                    const formToSubmit = pendingConfirmForm;
                    tutupConfirmModal();
                    formToSubmit.dataset.confirmApproved = '1';
                    formToSubmit.submit();
                }
            });

            confirmCancelBtn?.addEventListener('click', tutupConfirmModal);

            confirmOverlay?.addEventListener('click', function (event) {
                if (event.target === confirmOverlay) {
                    tutupConfirmModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && confirmOverlay?.classList.contains('is-open')) {
                    tutupConfirmModal();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
