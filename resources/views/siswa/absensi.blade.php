@extends('layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h4 class="m-0">Absensi: {{ $siswa->kelas->nama_kelas ?? '-' }}</h4>
            <a href="{{ route('siswa.dashboard') }}" class="btn btn-sm btn-light">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Info Kelas -->
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 150px;">Kelas</th>
                            <td>: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Wali Kelas</th>
                            <td>: {{ $siswa->kelas->waliKelas->nama ?? 'Nama Wali Kelas, S.Pd' }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Pelajaran</th>
                            <td>: {{ $siswa->kelas->tahunPelajaran->tahun ?? '2024/2025 - Semester 2' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Daftar Bulan -->
            <div class="row">
                @php
                    $bulan = [
                        ['nama' => 'Januari 2025', 'warna' => 'primary'],
                        ['nama' => 'Februari 2025', 'warna' => 'success'],
                        ['nama' => 'Maret 2025', 'warna' => 'warning'],
                        ['nama' => 'April 2025', 'warna' => 'info'],
                        ['nama' => 'Mei 2025', 'warna' => 'danger'],
                        ['nama' => 'Juni 2025', 'warna' => 'secondary'],
                    ];
                @endphp

                @foreach ($bulan as $b)
                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-{{ $b['warna'] }} text-white rounded p-3 mr-3">
                                    <i class="fas fa-calendar fa-2x"></i>
                                </div>
                                <a href="#" class="text-decoration-none font-weight-bold text-primary">
                                    {{ $b['nama'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endsection
