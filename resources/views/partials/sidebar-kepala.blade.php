<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <span>Perpustakaan</span>
    </div>
    <div class="sidebar-user">
        <div class="user-name">{{ Auth::user()->name }}</div>
        <div class="user-role">Kepala Perpustakaan</div>
    </div>
    <nav class="sidebar-menu">
        <a href="{{ route('kepala.dashboard') }}" class="{{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="{{ route('kepala.petugas') }}" class="{{ request()->routeIs('kepala.petugas*') ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i> Kelola Petugas
        </a>
        <a href="{{ route('kepala.anggota') }}" class="{{ request()->routeIs('kepala.anggota*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Data Anggota
        </a>
        <a href="{{ route('kepala.buku') }}" class="{{ request()->routeIs('kepala.buku*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Daftar Buku
        </a>
        <a href="{{ route('kepala.transaksi') }}" class="{{ request()->routeIs('kepala.transaksi*') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt"></i> Transaksi
        </a>
    </nav>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</aside>
