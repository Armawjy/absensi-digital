<?php

return [

    // ================= ADMIN =================
    [
        'title' => 'Dashboard',
        'route-name' => 'admin.dashboard',
        'icon' => 'tachometer-alt',
        'description' => 'Halaman utama admin',
        'roles' => ['admin'],
    ],
    [
        'title' => 'Data Siswa',
        'route-name' => 'admin.siswa.index',
        'icon' => 'users',
        'description' => 'Kelola data siswa',
        'roles' => ['admin'],
    ],
    [
        'title' => 'Data Guru',
        'route-name' => 'admin.guru.index',
        'icon' => 'chalkboard-teacher',
        'description' => 'Kelola data guru',
        'roles' => ['admin'],
    ],
    [
        'title' => 'Rekap Absensi',
        'route-name' => 'admin.absensi.rekap',
        'icon' => 'clipboard-list',
        'description' => 'Rekapitulasi absensi siswa',
        'roles' => ['admin'],
    ],
    [
        'title' => 'Profil',
        'route-name' => 'admin.profil',
        'icon' => 'user-cog',
        'description' => 'Profil akun admin',
        'roles' => ['admin'],
    ],

    // ================= GURU =================
    [
        'title' => 'Dashboard',
        'route-name' => 'guru.dashboard',
        'icon' => 'chalkboard-teacher',
        'description' => 'Halaman utama guru',
        'roles' => ['guru'],
    ],
    [
        'title' => 'Data Siswa Kelas',
        'route-name' => 'guru.siswa',
        'icon' => 'users',
        'description' => 'Lihat siswa yang diajar',
        'roles' => ['guru'],
    ],
    [
        'title' => 'Kelola Absensi',
        'route-name' => 'guru.wali.absensi.kelola',
        'icon' => 'calendar-check',
        'description' => 'Kelola absensi kelas',
        'roles' => ['guru'],
    ],
    [
        'title' => 'Rekap Absen',
        'route-name' => 'guru.wali.absensi.rekap',
        'icon' => 'clipboard-list',
        'description' => 'Rekap absensi siswa',
        'roles' => ['guru'],
    ],
    [
        'title' => 'Profil',
        'route-name' => 'guru.profil',
        'icon' => 'user',
        'description' => 'Lihat profil guru',
        'roles' => ['guru'],
    ],

    // ================= SISWA =================
    [
        'title' => 'Dashboard',
        'route-name' => 'siswa.dashboard',
        'icon' => 'home',
        'description' => 'Halaman utama siswa',
        'roles' => ['siswa'],
    ],
    [
        'title' => 'Absensi Saya',
        'route-name' => 'siswa.absensi',
        'icon' => 'calendar-check',
        'description' => 'Lihat absensi harian',
        'roles' => ['siswa'],
    ],
    [
        'title' => 'Notifikasi',
        'route-name' => 'siswa.notifikasi',
        'icon' => 'bell',
        'description' => 'Pesan dan notifikasi masuk',
        'roles' => ['siswa'],
    ],
    [
        'title' => 'Profil',
        'route-name' => 'siswa.profil',
        'icon' => 'user',
        'description' => 'Lihat dan ubah profil',
        'roles' => ['siswa'],
    ],

];
