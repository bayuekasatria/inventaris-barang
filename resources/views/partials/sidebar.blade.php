
<style>
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        height: 100vh;
        background: #172554;
        color: white;
        padding: 25px 18px;
        overflow-y: auto;
        z-index: 100;
    }

    .sidebar .brand {
        font-size: 21px;
        font-weight: bold;
        margin-bottom: 40px;
        padding-left: 10px;
    }

    .sidebar .menu-title {
        color: #94a3b8;
        font-size: 12px;
        margin: 25px 10px 12px;
        text-transform: uppercase;
    }

    .sidebar .menu a {
        display: block;
        color: #cbd5e1;
        text-decoration: none;
        padding: 13px 14px;
        border-radius: 8px;
        margin-bottom: 7px;
        font-size: 14px;
    }

    .sidebar .menu a.active,
    .sidebar .menu a:hover {
        background: #2563eb;
        color: white;
    }

    @media (max-width: 650px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }
    }

    .main-content {
    margin-left: 250px;
    min-height: 100vh;
    padding: 24px;
}

@media (max-width: 650px) {
    .main-content {
        margin-left: 0;
    }
}
</style>


<aside class="sidebar">
    <div class="brand">📦 Inventaris Barang</div>

    <div class="menu">
        @auth
        <div class="menu-title">Menu Utama</div>

                <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('items.index') }}"
           class="{{ request()->routeIs('items.*') ? 'active' : '' }}">
            📦 Data Barang
        </a>

        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            🗂️ Kategori Barang
        </a>

                <div class="menu-title">Transaksi</div>

                <a href="{{ route('loans.index') }}"
                   class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">
                    📋 Data Peminjaman
                </a>

                <a href="{{ route('returns.index') }}"
                   class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
                    ↩️ Pengembalian
                </a>

                <a href="{{ route('loans.history') }}"
                   class="{{ request()->routeIs('loans.history') ? 'active' : '' }}">
                    📚 Riwayat Peminjaman
                </a>

                <div class="menu-title">Pengaturan</div>
                <a href="#">
                    👥 Pengguna
                </a>
    @endauth
        <div class="menu-title">Akun</div>

        @guest
            <a href="{{ route('login') }}">🔐 Login</a>
            <a href="{{ route('register') }}">📝 Register</a>
        @else
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        style="width:100%; text-align:left; background:none; border:0; color:#cbd5e1; padding:13px 14px; cursor:pointer; font-size:14px;">
                    🚪 Keluar
                </button>
            </form>
        @endguest
    </div>
</aside>

