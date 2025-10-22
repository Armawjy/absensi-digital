<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('siswa.dashboard') }}" class="brand-link text-center">
        <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo" class="brand-image img-circle elevation-3"
             style="width: 35px; height: 35px; object-fit: cover; opacity: .95;">
        <span class="brand-text font-weight-light">SMA Ullul Albab</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Siswa' }}</a>
            </div>
        </div>

        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column">
                <li class="nav-item">
                    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('siswa.absensi') }}" class="nav-link {{ request()->routeIs('siswa.absensi.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Absensi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('siswa.profil') }}" class="nav-link {{ request()->routeIs('siswa.profil') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil Saya</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
