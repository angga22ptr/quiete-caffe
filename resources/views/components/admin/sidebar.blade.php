
<aside class="sidebar" id="sidebar">

    <!-- ==============================
         BRAND QUIETE CAFFE
    =============================== -->

    <div class="sidebar-brand">

        <div class="brand-logo">
            <i class="fa-solid fa-mug-hot"></i>
        </div>

        <h2>QUIETE CAFFE</h2>

        <p>Management System</p>

    </div>

    <!-- ==============================
         SIDEBAR MENU
    =============================== -->

    <div class="sidebar-menu">

        <!-- ==============================
             MENU UTAMA
        =============================== -->

        <div class="menu-label">MENU UTAMA</div>

        <!-- Dashboard -->

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>

        </a>

        <!-- ==============================
             MANAJEMEN
        =============================== -->

        <div class="menu-label">MANAJEMEN</div>

        <!-- Kategori Menu -->

        <a href="{{ route('admin.categories.index') }}"
           class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

            <i class="fa-solid fa-layer-group"></i>
            <span>Kategori Menu</span>

        </a>

        <!-- Data Produk -->

        <a href="{{ route('admin.products.index') }}"
           class="menu-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

            <i class="fa-solid fa-mug-saucer"></i>
            <span>Data Produk</span>

        </a>

        <!-- Manajemen Stok -->

        <a href="{{ route('admin.stocks.index') }}"
           class="menu-item {{ request()->routeIs('admin.stocks.*') ? 'active' : '' }}">

            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Manajemen Stok</span>

        </a>

        <!-- ==============================
             PENJUALAN
        =============================== -->

        <div class="menu-label">PENJUALAN</div>

        <!-- Data Transaksi -->

        <a href="{{ route('admin.transactions.index') }}" class="menu-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">

            <i class="fa-solid fa-receipt"></i>
            <span>Data Transaksi</span>

        </a>

        <!-- Laporan Penjualan -->

        <a href="{{ route('admin.reports.index') }}" class="menu-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

            <i class="fa-solid fa-chart-column"></i>
            <span>Laporan Penjualan</span>

        </a>

        <!-- ==============================
             SISTEM
        =============================== -->

        <div class="menu-label">SISTEM</div>

        <!-- Kelola Pengguna - SUDAH DIAKTIFKAN -->

        <a href="{{ route('admin.users.index') }}"
           class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

            <i class="fa-solid fa-users"></i>
            <span>Kelola Pengguna</span>

        </a>

        <!-- Pengaturan -->

        <a href="{{ route('admin.settings.edit') }}" class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

            <i class="fa-solid fa-gear"></i>
            <span>Pengaturan</span>

        </a>

        <a class="menu-item" href="{{ route('admin.profile.edit') }}"><i class="fa-solid fa-user"></i><span>Profil</span></a>
    </div>

    <!-- ==============================
         SIDEBAR BOTTOM / LOGOUT
    =============================== -->

    <div class="sidebar-bottom">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-btn">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Keluar</span>

            </button>

        </form>

    </div>

</aside>
