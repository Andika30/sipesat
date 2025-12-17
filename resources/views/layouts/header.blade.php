<!-- Header Navbar -->
<nav class="app-header navbar navbar-expand bg-body shadow-sm">
    <div class="container-fluid">
        <!-- Left -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#">
                    <i class="bi bi-list fs-4"></i>
                </a>
            </li>
        </ul>


        <!-- Right -->
        <ul class="navbar-nav ms-auto align-items-center">
            <!-- Fullscreen -->
            <li class="nav-item me-2">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                </a>
            </li>


            <!-- User Dropdown -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                    <img src="/assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow-sm me-2"
                        alt="User" />
                    <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->username }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li class="user-header text-bg-primary text-center">
                        <img src="/assets/img/user2-160x160.jpg" class="rounded-circle shadow mb-2" alt="User" />
                        <p class="mb-0">{{ auth()->user()->username }}</p>
                    </li>
                    <li class="user-footer d-flex justify-content-between px-3 py-2">
                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>


<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Logout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-box-arrow-right text-danger fs-1 mb-3"></i>
                <p class="fs-6">Apakah Anda yakin ingin keluar dari aplikasi?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Ya, Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
