<aside class="app-sidebar" id="appSidebar">
    <!-- Brand Logo -->
    <div class="sidebar-header">
        <a href="{{ route('agent.dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" class="sidebar-brand-img">
        </a>
    </div>

    <!-- Role Label -->
    <div class="sidebar-role-label">MENU AGEN</div>

    <!-- Navigation Menu -->
    <ul class="sidebar-nav">
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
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
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.distribution.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.distribution.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Kuota & Distribusi</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.receipts.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.receipts.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i>
                <span>Konfirmasi Penerimaan</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.csat.create') }}" class="sidebar-nav-link {{ request()->routeIs('agent.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Evaluasi CSAT</span>
            </a>
        </li>
    </ul>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" id="agentLogoutForm">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
        <div class="sidebar-caption">
            <strong class="text-white d-block">BULOG</strong>
            Untuk Ketahanan Pangan Indonesia
        </div>
    </div>
</aside>

