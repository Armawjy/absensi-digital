<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}"
        class="brand-link d-flex align-items-center justify-content-center text-center"
        style="gap: 8px; padding: 10px 0;">
        <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo" class="brand-image img-circle elevation-3"
            style="width: 35px; height: 35px; object-fit: cover; border-radius: 50%; opacity: .95;">
        <span class="brand-text font-weight-semibold text-white"
            style="font-size: 15px; line-height: 1.2; letter-spacing: 0.4px;">
            SMA Ullul<br>Albab Makassar
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="info">
                <a href="#" class="d-block">Admin, S.Kom</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- MASTER DATA -->
                <li class="nav-header">MASTER DATA</li>

                <!-- BIODATA -->
                <li
                    class="nav-item has-treeview {{ request()->routeIs('admin.siswa.*') || request()->routeIs('admin.guru.*') || request()->routeIs('admin.admin.*') || request()->routeIs('admin.piket.*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->routeIs('admin.siswa.*') || request()->routeIs('admin.guru.*') || request()->routeIs('admin.admin.*') || request()->routeIs('admin.piket.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Biodata
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.siswa.index') }}"
                                class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Siswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.guru.index') }}"
                                class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Guru</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.admin.index') }}"
                                class="nav-link {{ request()->routeIs('admin.admin.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Admin</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.piket.index') }}"
                                class="nav-link {{ request()->routeIs('admin.piket.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Piket</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ADMINISTRASI -->
                <li
                    class="nav-item has-treeview {{ request()->routeIs('admin.data-sekolah.*') || request()->routeIs('admin.tahun-pelajaran.*') || request()->routeIs('admin.kelas.*') || request()->routeIs('admin.hari-libur.*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->routeIs('admin.data-sekolah.*') || request()->routeIs('admin.tahun-pelajaran.*') || request()->routeIs('admin.kelas.*') || request()->routeIs('admin.hari-libur.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Administrasi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.data-sekolah.index') }}"
                                class="nav-link {{ request()->routeIs('admin.data-sekolah.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Sekolah</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.tahun-pelajaran.index') }}"
                                class="nav-link {{ request()->routeIs('admin.tahun-pelajaran.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Tahun Pelajaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.kelas.index') }}"
                                class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Kelas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.hari-libur.index') }}"
                                class="nav-link {{ request()->routeIs('admin.hari-libur.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Hari Libur</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ABSENSI -->
                <li class="nav-header">ABSENSI</li>
                <li class="nav-item">
                    <a href="{{ route('admin.absensi.index') }}"
                        class="nav-link {{ request()->routeIs('admin.absensi.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>Absensi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.absensi.rekap') }}"
                        class="nav-link {{ request()->routeIs('admin.absensi.rekap') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Rekap Absensi</p>
                    </a>
                </li>

                <!-- NOTIFIKASI -->
                <li class="nav-header">NOTIFIKASI</li>
                <li class="nav-item">
                    <a href="{{ route('admin.notifikasi') }}"
                        class="nav-link {{ request()->routeIs('admin.notifikasi') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Notifikasi</p>
                    </a>
                </li>

                <!-- PROFIL & LOGOUT -->
                <li class="nav-header">SAYA</li>
                <li class="nav-item">
                    <a href="{{ route('admin.profil') }}"
                        class="nav-link {{ request()->routeIs('admin.profil') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil Saya</p>
                    </a>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>

                    <a href="#" class="nav-link text-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
