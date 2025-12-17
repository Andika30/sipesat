<!--begin::Sidebar-->
<aside class="app-sidebar bg-dark shadow-lg" data-bs-theme="dark">
    <!-- Brand -->
    <div class="sidebar-brand border-bottom">
        <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center gap-2">
            <img src="/assets/img/AdminLTELogo.png" alt="Logo" class="brand-image opacity-75" />
            <span class="brand-text fw-semibold">SIPESAT</span>
        </a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar-wrapper">
        <nav class="mt-3">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Divider -->
                <li class="nav-header text-uppercase text-muted small px-3 mt-3">Menu Utama</li>

                <!-- Laporan -->
                <li class="nav-item">
                    <a href="{{ route('laporan') }}"
                        class="nav-link {{ request()->routeIs('laporan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Laporan</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
<!--end::Sidebar-->

<!-- Custom Style -->
<style>
    .app-sidebar {
        border-radius: 0 16px 16px 0;
    }

    .sidebar-menu .nav-link {
        border-radius: 10px;
        margin: 4px 8px;
        transition: all 0.2s ease-in-out;
    }

    .sidebar-menu .nav-link.active,
    .sidebar-menu .nav-link:hover {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
    }

    .sidebar-menu .nav-link.active .nav-icon,
    .sidebar-menu .nav-link:hover .nav-icon {
        color: #fff;
    }

    .sidebar-menu .nav-icon {
        font-size: 1.1rem;
    }

    .nav-header {
        letter-spacing: 0.05em;
    }
</style>
