@php
    $userLogin = auth()->user();
    if ($userLogin) {
        $userLogin->resetCacheHakAkses();
    }
    $punyaMenuAdmin = $userLogin && $userLogin->memilikiSalahSatuHakAkses([
        'admin.dashboard', 'admin.agen', 'admin.batch', 'admin.pengajuan',
        'admin.spk_roc', 'admin.spk_moora', 'admin.spk_detail', 'admin.distribusi',
        'admin.traceability', 'admin.csat', 'admin.pengaturan', 'admin.rbac',
    ]);
    $punyaMenuAgen = $userLogin && $userLogin->memilikiSalahSatuHakAkses([
        'agen.dashboard', 'agen.pengajuan', 'agen.distribusi',
        'agen.penerimaan', 'agen.traceability', 'agen.csat',
    ]);
@endphp

@if($punyaMenuAdmin)
    <div class="sidebar-role-label">PANEL ADMIN</div>
    <ul class="sidebar-nav mb-2">
        @if($userLogin->memilikiHakAkses('admin.dashboard'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.agen'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.agents.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i>
                <span>Data Agen / Toko</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.batch'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.batches.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.batches.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Data Beras / Batch</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.pengajuan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.applications.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                <span>Pengajuan Kebutuhan</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.spk_roc'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.roc') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.roc') ? 'active' : '' }}">
                <i class="bi bi-award"></i>
                <span>Peringkat Agen ROC</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.spk_moora'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.moora') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.moora') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Rekomendasi Kuota</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.spk_detail'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.spk.detail') }}" class="sidebar-nav-link {{ request()->routeIs('admin.spk.detail') ? 'active' : '' }}">
                <i class="bi bi-calculator"></i>
                <span>Detail Rumus ROC-MOORA</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.distribusi'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.distributions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.distributions.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Distribusi Beras</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.traceability'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.csat'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.csat.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Evaluasi CSAT</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.pengaturan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan Akun</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('admin.rbac'))
        <li class="sidebar-nav-item">
            <a href="{{ route('admin.rbac.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.rbac.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i>
                <span>Manajemen RBAC</span>
            </a>
        </li>
        @endif
    </ul>
@endif

@if($punyaMenuAgen)
    <div class="sidebar-role-label">MENU AGEN</div>
    <ul class="sidebar-nav mb-2">
        @if($userLogin->memilikiHakAkses('agen.dashboard'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard Agen</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('agen.pengajuan'))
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

        @if($userLogin->memilikiHakAkses('agen.distribusi'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.distribution.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.distribution.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Kuota &amp; Distribusi</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('agen.penerimaan'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.receipts.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.receipts.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i>
                <span>Konfirmasi Penerimaan</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('agen.traceability'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.traceability.index') }}" class="sidebar-nav-link {{ request()->routeIs('agent.traceability.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Traceability Agen</span>
            </a>
        </li>
        @endif

        @if($userLogin->memilikiHakAkses('agen.csat'))
        <li class="sidebar-nav-item">
            <a href="{{ route('agent.csat.create') }}" class="sidebar-nav-link {{ request()->routeIs('agent.csat.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                <span>Riwayat CSAT &amp; Dokumentasi</span>
            </a>
        </li>
        @endif
    </ul>
@endif
