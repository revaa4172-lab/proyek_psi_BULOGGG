<aside class="app-sidebar" id="appSidebar">
    <!-- Brand Logo -->
    <div class="sidebar-header" style="padding: 20px 14px;">
        <a href="{{ route('agent.dashboard') }}" class="d-flex align-items-center justify-content-center text-decoration-none w-100">
            <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" style="width: 190px; max-width: 95%; height: auto; max-height: none; object-fit: contain; display: block;">
        </a>
    </div>

    <!-- Role Label -->
    <div class="sidebar-role-label">MENU AGEN ({{ auth()->user()->peran ?? 'Agen' }})</div>

    <!-- Dynamic Navigation Menu berdasarkan RBAC Database -->
    @php $userLogin = auth()->user(); @endphp
    <ul class="sidebar-nav">
        @if($userLogin && $userLogin->memilikiHakAkses('agen.dashboard'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('agen.pengajuan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.applications.create') }}" class="sidebar-nav-link {{ request()->routeIs('agent.applications.create') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                <span>Ajukan Kebutuhan</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.applications.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.applications.index') || request()->routeIs('agent.applications.show') ? 'active' : '' }}">
                <i class="bi bi-list-check"></i>
                <span>Status Pengajuan</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('agen.distribusi'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.distribution.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.distribution.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Kuota &amp; Distribusi</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('agen.penerimaan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.receipts.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.receipts.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i>
                <span>Konfirmasi Penerimaan</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('agen.traceability'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability</span>
            </a>
        </li>
        @endif

        @if($userLogin && $userLogin->memilikiHakAkses('agen.csat'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.csat.create') }}" class="sidebar-nav-link {{ request()->routeIs('agent.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Riwayat CSAT &amp; Dokumentasi</span>
            </a>
        </li>
        @endif
    </ul>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" id="agentLogoutForm">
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
