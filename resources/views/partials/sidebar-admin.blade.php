<aside class="app-sidebar" id="appSidebar">
    <!-- Brand Logo & Mobile Close -->
    <div class="sidebar-header">
        <a href="{{ route(auth()->user()->routeTujuanUtama()) }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/images/bulog-logo.png') }}?v=2" alt="Perum BULOG" class="sidebar-brand-img">
        </a>
        <button type="button" class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Menu Dinamis Berdasarkan Matriks RBAC Database -->
    <div class="flex-grow-1 overflow-y-auto" id="sidebarMenuContainer">
        @include('partials.sidebar-menu-items')
    </div>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer">
        <div class="small text-white-50 px-2 mb-2 text-truncate" title="{{ auth()->user()->nama_lengkap ?? '' }}">
            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->nama_lengkap ?? 'Pengguna' }} ({{ auth()->user()->peran ?? '-' }})
        </div>
        <form method="POST" action="{{ route('logout') }}" id="adminLogoutForm">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>
        <div class="sidebar-caption">
            <strong class="text-white d-block">PERUM BULOG PAREPARE</strong>
            Untuk Ketahanan Pangan Indonesia
        </div>
    </div>
</aside>
