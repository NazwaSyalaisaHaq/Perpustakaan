<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">📚</div>
        <div class="brand-text">
            <strong>Perpustakaan</strong>
            <span>NUSANTARA</span>
        </div>
    </div>

    <div class="sidebar-menu">
        <p class="menu-label">MENU UTAMA</p>

        <a href="{{ url('/dashboard') }}"
           class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <span>▦</span>
            Dashboard
        </a>

        <a href="{{ url('/buku') }}"
           class="menu-item {{ request()->is('buku*') ? 'active' : '' }}">
            <span>📚</span>
            Data Buku
        </a>

        <a href="{{ url('/anggota') }}"
           class="menu-item {{ request()->is('anggota*') ? 'active' : '' }}">
            <span>👥</span>
            Data Anggota
        </a>

        <a href="{{ url('/peminjaman') }}"
           class="menu-item {{ request()->is('peminjaman*') ? 'active' : '' }}">
            <span>📖</span>
            Peminjaman
        </a>

        <a href="{{ url('/pengembalian') }}"
           class="menu-item {{ request()->is('pengembalian*') ? 'active' : '' }}">
            <span>↩</span>
            Pengembalian
        </a>
    </div>

    <div class="sidebar-bottom">

        <a href="{{ url('/profil') }}"
           class="sidebar-admin"
           style="text-decoration: none; color: inherit;">

            <div class="admin-avatar">A</div>

            <div>
                <strong>Administrator</strong>
                <small>Admin Perpustakaan</small>
            </div>

        </a>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                ↪ Keluar
            </button>
        </form>

    </div>

</aside>