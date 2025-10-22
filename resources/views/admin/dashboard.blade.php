@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="text-dark fw-bold mb-0">Dashboard</h1>
            <span class="text-muted">Anda berhasil login sebagai <b>ADMIN</b></span>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid px-3 pb-4">
        <div class="row g-4">
            {{-- Data Siswa --}}
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card dashboard-card text-center bg-primary text-white shadow-sm">
                    <div class="card-body">
                        <div class="icon-top mb-2">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">{{ $jumlahSiswa }}</h3>
                        <p class="mb-3">Data Siswa</p>
                        <a href="{{ url('admin/siswa') }}" class="btn btn-light btn-sm fw-semibold">
                            Lihat detail <i class="fas fa-arrow-circle-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Data Guru --}}
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card dashboard-card text-center bg-success text-white shadow-sm">
                    <div class="card-body">
                        <div class="icon-top mb-2">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">{{ $jumlahGuru }}</h3>
                        <p class="mb-3">Data Guru</p>
                        <a href="{{ url('admin/guru') }}" class="btn btn-light btn-sm fw-semibold">
                            Lihat detail <i class="fas fa-arrow-circle-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Data Admin --}}
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card dashboard-card text-center bg-warning text-dark shadow-sm">
                    <div class="card-body">
                        <div class="icon-top mb-2">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">{{ $jumlahAdmin }}</h3>
                        <p class="mb-3">Data Admin</p>
                        <a href="{{ url('admin/admin') }}" class="btn btn-dark btn-sm fw-semibold">
                            Lihat detail <i class="fas fa-arrow-circle-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Data Kelas --}}
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card dashboard-card text-center bg-danger text-white shadow-sm">
                    <div class="card-body">
                        <div class="icon-top mb-2">
                            <i class="fas fa-school fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">{{ $jumlahKelas }}</h3>
                        <p class="mb-3">Data Kelas</p>
                        <a href="{{ url('admin/kelas') }}" class="btn btn-light btn-sm fw-semibold">
                            Lihat detail <i class="fas fa-arrow-circle-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Data Tahun Pelajaran --}}
            <div class="col-lg-3 col-md-6 col-12">
                <div class="card dashboard-card text-center bg-info text-white shadow-sm">
                    <div class="card-body">
                        <div class="icon-top mb-2">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">{{ $jumlahTahunPelajaran }}</h3>
                        <p class="mb-3">Data Tahun Pelajaran</p>
                        <a href="{{ url('admin/tahun-pelajaran') }}" class="btn btn-light btn-sm fw-semibold">
                            Lihat detail <i class="fas fa-arrow-circle-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tambahan grafik kecil --}}
        <div class="card mt-5 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> Statistik Singkat</h5>
            </div>
            <div class="card-body">
                <canvas id="dashboardChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    body {
        background-color: #f4f6f9 !important;
    }

    .content-wrapper {
        padding: 20px !important;
    }

    .dashboard-card {
        border-radius: 15px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .icon-top i {
        background: rgba(255, 255, 255, 0.2);
        padding: 12px;
        border-radius: 50%;
    }

    .btn-light, .btn-dark {
        border-radius: 30px;
        padding: 5px 12px;
    }

    .card {
        border-radius: 12px;
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dashboardChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Siswa', 'Guru', 'Admin', 'Kelas', 'Tahun Pelajaran'],
            datasets: [{
                label: 'Jumlah Data',
                data: [
                    {{ $jumlahSiswa }},
                    {{ $jumlahGuru }},
                    {{ $jumlahAdmin }},
                    {{ $jumlahKelas }},
                    {{ $jumlahTahunPelajaran }}
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@stop
