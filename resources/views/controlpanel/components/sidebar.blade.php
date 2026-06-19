<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">

        <div class="sidebar-brand sidebar-brand-sm">
            <img src="{{ asset('assets/img/logo_perpustakaan.png') }}"
     alt="logo"
     style="width:30px; height:30px; border-radius:50%; object-fit:cover;">
        </div>

        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">PM</a>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-header">MAIN MENU</li>

            {{-- ADMIN MENU --}}
            @if(session('role') == 'admin')

                <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-fire"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="#">
                        <i class="fas fa-book"></i>
                        <span>Buku</span>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="#">
                        <i class="fas fa-handshake"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>

            @endif


            {{-- USER MENU --}}
            @if(session('role') == 'user')

                <li class="{{ Route::is('user.dashboard*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('user.dashboard') }}">
                        <i class="fas fa-fire"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="#">
                        <i class="fas fa-history"></i>
                        <span>Riwayat Pinjaman</span>
                    </a>
                </li>

            @endif

            <li>
                <a class="nav-link text-danger" href="{{ route('signout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>
</div>
