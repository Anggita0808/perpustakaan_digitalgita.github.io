<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <span>Perpustakaan</span>
    </div>
    <div class="sidebar-user">
        <div class="user-name">{{ Auth::user()->name }}</div>
        <div class="user-role">Petugas</div>
    </div>
    <nav class="sidebar-menu">
        <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="{{ route('petugas.buku') }}" class="{{ request()->routeIs('petugas.buku*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Kelola Buku
        </a>
        <a href="{{ route('petugas.pengajuan') }}" class="{{ request()->routeIs('petugas.pengajuan*') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Pengajuan
        </a>
        <a href="{{ route('petugas.pengembalian') }}" class="{{ request()->routeIs('petugas.pengembalian*') ? 'active' : '' }}">
            <i class="fas fa-undo-alt"></i> Pengembalian
        </a>
        <a href="{{ route('petugas.profile') }}" class="{{ request()->routeIs('petugas.profile*') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> Profile
        </a>
    </nav>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</aside>
