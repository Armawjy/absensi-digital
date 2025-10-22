<nav class="main-header navbar navbar-expand navbar-light bg-white border-bottom shadow-sm">
    <!-- Left side -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('siswa.dashboard') }}" class="nav-link">Dashboard</a>
        </li>
    </ul>

    <!-- Right side -->
    <ul class="navbar-nav ml-auto align-items-center">
        <!-- Profil dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle"></i>
                <span class="ml-1">{{ Auth::user()->name ?? 'Siswa' }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ route('siswa.profil') }}" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> Profil Saya
                </a>
                <div class="dropdown-divider"></div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <a href="#" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
