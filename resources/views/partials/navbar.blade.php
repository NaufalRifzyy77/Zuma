<header class="app-navbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="mobile-menu-btn" id="mobileMenuToggle" aria-label="Buka menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h2 class="navbar-module-title">@yield('module_title', 'Dashboard')</h2>
            <p class="navbar-module-subtitle">Sistem Inventaris Toko Sembako</p>
        </div>
    </div>

    <div>
        <span class="status-badge-active">
            <i class="bi bi-check-circle-fill"></i>
            <span>Sistem aktif</span>
        </span>
    </div>
</header>
