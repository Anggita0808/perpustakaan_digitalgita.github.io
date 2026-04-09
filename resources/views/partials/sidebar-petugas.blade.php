<aside class="sidebar">
    <div class="sidebar-brand">
        [PERPUS] Perpustakaan
    </div>
    <div class="sidebar-user">
        <div class="user-name">{{ Auth::user()->name }}</div>
        <div class="user-role">Petugas</div>
    </div>
    <nav class="sidebar-menu">
        <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            &raquo; Dashboard
        </a>
        <a href="{{ route('petugas.buku') }}" class="{{ request()->routeIs('petugas.buku*') ? 'active' : '' }}">
            &raquo; Kelola Buku
        </a>
        <a href="{{ route('petugas.pengajuan') }}" class="{{ request()->routeIs('petugas.pengajuan*') ? 'active' : '' }}">
            &raquo; Pengajuan
        </a>
        <a href="{{ route('petugas.pengembalian') }}" class="{{ request()->routeIs('petugas.pengembalian*') ? 'active' : '' }}">
            &raquo; Pengembalian
        </a>
        <a href="{{ route('petugas.profile') }}" class="{{ request()->routeIs('petugas.profile*') ? 'active' : '' }}">
            &raquo; Profile
        </a>
    </nav>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">&laquo; Logout</button>
        </form>
    </div>
</aside>
