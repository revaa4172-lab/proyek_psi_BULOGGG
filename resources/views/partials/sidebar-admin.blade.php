<aside class="app-sidebar" id="appSidebar">
    <!-- Brand Logo -->
    <div class="sidebar-header" style="padding: 20px 14px;">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center justify-content-center text-decoration-none w-100">
            <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" style="width: 190px; max-width: 95%; height: auto; max-height: none; object-fit: contain; display: block;">
        </a>
    </div>

    <!-- Role Label -->
    <div class="sidebar-role-label">PANEL ADMIN ({{ auth()->user()->peran ?? 'Admin' }})</div>

    <!-- Dynamic Navigation Menu berdasarkan RBAC Database -->
    @php $userLogin = auth()->user(); @endphp
    <ul class="sidebar-nav">
        @if($userLogin && $userLogin->memilikiHakAkses('admin.dashboard'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.agen'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.agents.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i>
                <span>Data Agen / Toko</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.batch'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.batches.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.batches.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Data Beras / Batch</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.pengajuan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.applications.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                <span>Pengajuan Kebutuhan</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.spk_roc'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.roc') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.roc') ? 'active' : '' }}">
                <i class="bi bi-award"></i>
                <span>Peringkat Agen ROC</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.spk_moora'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.moora') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.moora') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Rekomendasi Kuota</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.spk_detail'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.detail') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.detail') ? 'active' : '' }}">
                <i class="bi bi-calculator"></i>
                <span>Detail Rumus &amp; Perhitungan ROC-MOORA</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.distribusi'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.distributions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.distributions.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Distribusi Beras</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.traceability'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.csat'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.csat.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Evaluasi CSAT</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.pengaturan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan Akun</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('admin.rbac'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.rbac.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.rbac.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i>
                <span>Manajemen Role &amp; Hak Akses (RBAC)</span>
            </a>
        </li>
        @endif
    </ul>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" id="adminLogoutForm">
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
