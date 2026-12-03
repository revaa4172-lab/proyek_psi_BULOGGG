<aside class="app-sidebar" id="appSidebar">
    <!-- Brand Logo -->
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/images/bulog-logo.png') }}" alt="Perum BULOG" class="sidebar-brand-img">
        </a>
    </div>

    <!-- Role Label -->
    <div class="sidebar-role-label">PANEL ADMIN</div>

    <!-- Navigation Menu -->
    <ul class="sidebar-nav">
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.agents.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i>
                <span>Data Agen / Toko</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.batches.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.batches.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Data Beras / Batch</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.applications.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                <span>Pengajuan Kebutuhan</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.roc') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.roc') ? 'active' : '' }}">
                <i class="bi bi-award"></i>
                <span>Peringkat Agen ROC</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.moora') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.moora') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Rekomendasi Kuota</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.distributions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.distributions.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Distribusi Beras</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.csat.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Evaluasi CSAT</span>
            </a>
        </li>
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan Akun</span>
            </a>
        </li>
    </ul>

    <!-- Footer Logout & Caption -->
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" id="adminLogoutForm">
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

