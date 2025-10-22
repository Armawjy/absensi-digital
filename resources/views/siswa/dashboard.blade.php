@extends('layouts.app')

@section('content')
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h4 class="m-0">Dashboard Siswa</h4>
        <span class="text-muted">
            <i class="fas fa-user"></i> {{ session('user_name') }}
        </span>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- CARD MENU --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-success shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center flex-column">
                        <div class="w-100 d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="font-weight-bold mb-1">Absensi</h5>
                                <p class="mb-2">Kehadiran Saya</p>
                                <a href="{{ route('siswa.absensi') }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-calendar-check"></i> Lihat Detail
                                </a>
                            </div>
                            <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                        </div>
                        <div id="sparkline-1" style="width:120px; height:40px; margin-top:10px;"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card text-white bg-info shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center flex-column">
                        <div class="w-100 d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="font-weight-bold mb-1">Profil</h5>
                                <p class="mb-2">Data Diri Saya</p>
                                <a href="{{ route('siswa.profil') }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-user"></i> Lihat Detail
                                </a>
                            </div>
                            <i class="fas fa-user-circle fa-3x opacity-50"></i>
                        </div>
                        {{-- Biar tinggi sama dengan kartu Absensi --}}
                        <div style="height:40px; margin-top:10px;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- NOTIFIKASI TERBARU --}}
        <div class="card mt-4">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0"><i class="fas fa-bell"></i> Notifikasi Terbaru</h5>
            </div>
            <div class="card-body">
                @if (isset($notifikasi) && $notifikasi->count() > 0)
                    <ul class="list-group">
                        @foreach ($notifikasi as $notif)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $notif->pesan }}
                                <span class="badge badge-secondary">{{ $notif->created_at->format('d/m/Y') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">Tidak ada notifikasi baru.</p>
                @endif
            </div>
        </div>

    </div>
</section>
@endsection
