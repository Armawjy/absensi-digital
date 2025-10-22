@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-primary">Dashboard Admin</h1>
                    <p class="text-muted mb-0">Selamat datang di sistem absensi SMA Ulul Albab Maassar</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>120</h3>
                            <p>Total Siswa</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <a href="{{ route('admin.siswa.index') }}" class="small-box-footer">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>15</h3>
                            <p>Total Guru</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <a href="{{ route('admin.guru.index') }}" class="small-box-footer">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>8</h3>
                            <p>Kelas Terdaftar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <a href="{{ route('admin.kelas.index') }}" class="small-box-footer">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>90%</h3>
                            <p>Tingkat Kehadiran</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <a href="{{ route('admin.absensi.rekap') }}" class="small-box-footer">
                            Lihat Rekap <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Banner Sekolah -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo Sekolah"
                         class="img-circle mb-3" width="100">
                    <h4 class="font-weight-bold mb-1">SMA Ulul Albab Maassar</h4>
                    <p class="text-muted">Sistem Informasi Absensi Digital Guru & Siswa</p>
                    <hr>
                    <p class="mb-0">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Tahun Ajaran: <strong>2025 / 2026</strong>
                    </p>
                </div>
            </div>

        </div><!-- /.container-fluid -->
    </section>
@endsection
