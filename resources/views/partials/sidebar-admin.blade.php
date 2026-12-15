<aside class="app-sidebar" id="appSidebar" style="--sb-bg: #6faeed; --sb-text: #1e293b; --sb-hover: rgba(0, 0, 0, 0.06); background-color: var(--sb-bg); background-image: none; border-right: 1px solid rgba(0, 0, 0, 0.1); color: var(--sb-text);">
    <!-- Brand Logo & Mobile Close -->
    <div class="sidebar-header" style="background-color: transparent; border-bottom: 1px solid rgba(0, 0, 0, 0.1);">
        <a href="{{ route(auth()->user()->routeTujuanUtama()) }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/images/bulog-logo.png') }}?v=2" alt="Perum BULOG" class="sidebar-brand-img">
        </a>
        <button type="button" class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn" aria-label="Tutup Menu" style="color: inherit;">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Menu Dinamis Berdasarkan Matriks RBAC Database -->
    <div class="flex-grow-1 overflow-y-auto" id="sidebarMenuContainer">
        @include('partials.sidebar-menu-items')
    </div>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer" style="background-color: transparent; border-top: 1px solid rgba(0, 0, 0, 0.1);">
        <div class="small px-2 mb-2 text-truncate" style="color: inherit; opacity: 0.85;" title="{{ auth()->user()->nama_lengkap ?? '' }}">
            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->nama_lengkap ?? 'Pengguna' }} ({{ auth()->user()->peran ?? '-' }})
        </div>
        <form method="POST" action="{{ route('logout') }}" id="adminLogoutForm">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>
        <div class="sidebar-caption" style="color: inherit;">
            <strong class="d-block" style="color: inherit;">PERUM BULOG PAREPARE</strong>
            Untuk Ketahanan Pangan Indonesia
        </div>
    </div>

    <style>
        #appSidebar a:not(.active),
        #appSidebar .nav-link:not(.active),
        #appSidebar .sidebar-link:not(.active),
        #appSidebar .nav-header,
        #appSidebar .sidebar-heading {
            color: var(--sb-text) !important;
        }
        #appSidebar a:not(.active):hover,
        #appSidebar .nav-link:not(.active):hover,
        #appSidebar .sidebar-link:not(.active):hover {
            background-color: var(--sb-hover) !important;
        }
    </style>
</aside>