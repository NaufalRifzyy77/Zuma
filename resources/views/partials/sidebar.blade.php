<aside class="app-sidebar" id="appSidebar">
    <div>
        <div class="sidebar-brand">
            <div class="brand-logo-box">
                <i class="bi bi-shop"></i>
            </div>
            <div>
                <h1 class="brand-title">Sistem Inventaris</h1>
                <p class="brand-subtitle">Toko Sembako</p>
            </div>
        </div>

        <div class="sidebar-nav-section">
            <div class="sidebar-nav-label">Menu Utama</div>
            <nav class="sidebar-nav" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('barang.index') }}"
                   class="sidebar-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Barang &amp; Kategori</span>
                </a>
                <a href="{{ route('kategori.index') }}"
                   class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Pengelolaan Kategori</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-tip-card">
            <p class="sidebar-tip-title">Stok rapi, toko siap.</p>
            <p class="sidebar-tip-desc">Pantau persediaan setiap hari agar usaha tetap lancar.</p>
        </div>

        <div class="sidebar-profile">
            <div class="profile-avatar">AT</div>
            <div>
                <div class="profile-name">{{ session('admin_user.nama_lengkap', 'Admin Toko') }}</div>
                <div class="profile-role">Administrator</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
