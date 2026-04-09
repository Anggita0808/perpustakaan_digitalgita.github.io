<aside class="sidebar">
    <div class="sidebar-brand">
        [PERPUS] Perpustakaan
    </div>
    <div class="sidebar-user">
        <div class="user-name">{{ Auth::user()->name }}</div>
        <div class="user-role">Kepala Perpustakaan</div>
    </div>
    <nav class="sidebar-menu">
        <a href="{{ route('kepala.dashboard') }}" class="{{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
            &raquo; Dashboard
        </a>
        <a href="{{ route('kepala.petugas') }}" class="{{ request()->routeIs('kepala.petugas*') ? 'active' : '' }}">
            &raquo; Kelola Petugas
        </a>
        <a href="{{ route('kepala.anggota') }}" class="{{ request()->routeIs('kepala.anggota*') ? 'active' : '' }}">
            &raquo; Data Anggota
        </a>
        <a href="{{ route('kepala.buku') }}" class="{{ request()->routeIs('kepala.buku*') ? 'active' : '' }}">
            &raquo; Daftar Buku
        </a>
        <a href="{{ route('kepala.transaksi') }}" class="{{ request()->routeIs('kepala.transaksi*') ? 'active' : '' }}">
            &raquo; Transaksi
        </a>
    </nav>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">&laquo; Logout</button>
        </form>
    </div>
</aside>
