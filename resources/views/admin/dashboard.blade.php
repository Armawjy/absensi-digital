@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1 class="text-primary fw-bold">Dashboard</h1>
@stop

@section('content')
<div class="row">
    {{-- Data Siswa --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $jumlahSiswa }}</h3>
                <p>Data Siswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ url('admin/siswa') }}" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Data Guru --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $jumlahGuru }}</h3>
                <p>Data Guru</p>
            </div>
            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <a href="{{ url('admin/guru') }}" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Data Admin --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $jumlahAdmin }}</h3>
                <p>Data Admin</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <a href="{{ url('admin/admin') }}" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Data Kelas --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $jumlahKelas }}</h3>
                <p>Data Kelas</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ url('admin/kelas') }}" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Data Tahun Pelajaran --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $jumlahTahunPelajaran }}</h3>
                <p>Data Tahun Pelajaran</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <a href="{{ url('admin/tahun-pelajaran') }}" class="small-box-footer">
                Lihat detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Tambahan grafik kecil --}}
<div class="card mt-4">
    <div class="card-header bg-light">
        <h5><i class="fas fa-chart-bar me-2"></i> Statistik Singkat</h5>
    </div>
    <div class="card-body">
        <canvas id="dashboardChart" height="100"></canvas>
    </div>
</div>
@stop

@section('css')
    <style>
        .small-box {
            border-radius: 15px;
        }
        .small-box .icon {
            top: 10px;
            right: 10px;
            opacity: 0.3;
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
                    borderWidth: 1
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
@stop
