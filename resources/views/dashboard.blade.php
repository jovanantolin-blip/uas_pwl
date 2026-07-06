@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row align-items-center mb-5">
    <div class="col-lg-7">
        <h1 class="display-6 fw-bold text-dark mb-3" style="letter-spacing: -0.5px;">Selamat Datang di SIAKAD</h1>
        <p class="text-muted mb-4 fs-6" style="line-height: 1.6;">Sistem Informasi Akademik terpadu untuk kemudahan pengelolaan data kampus, perkuliahan, dan kartu rencana studi Anda secara modern dan efisien.</p>
        
        @if (!Auth::check())
            <a href="{{ route('login') }}" class="btn btn-primary-custom px-4 py-2 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
            </a>
        @else
            <div class="d-inline-flex align-items-center bg-white rounded p-2 px-3 border" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.03);">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; background-color: #eff6ff; color: #2563eb;">
                    <i class="bi bi-person-check-fill fs-5"></i>
                </div>
                <div>
                    <div class="small text-muted" style="font-size: 11px;">Status Pengguna Aktif</div>
                    <span class="fw-bold text-dark me-2">{{ Auth::user()->name }}</span>
                    <span class="badge text-uppercase px-2 py-1" style="font-size: 10px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">{{ Auth::user()->role }}</span>
                </div>
            </div>
        @endif
    </div>
    <div class="col-lg-5 d-none d-lg-block text-end">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-5" style="background-color: #eff6ff; border: 1px solid #bfdbfe; width: 280px; height: 280px;">
            <i class="bi bi-mortarboard-fill" style="font-size: 7rem; color: #2563eb; opacity: 0.9;"></i>
        </div>
    </div>
</div>

@if (Auth::check())
    @php
        $role = strtolower(Auth::user()->role);
    @endphp

    @if ($role === 'admin')
        <!-- MENU KHUSUS ADMINISTRATOR -->
        <div class="d-flex align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-grid-fill me-2 text-primary"></i>Modul Administrator</h5>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover">
                    <div class="mb-3">
                        <div class="rounded-3 d-inline-flex p-3" style="background-color: #eff6ff; color: #2563eb;">
                            <i class="bi bi-person-video3 fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1">Data Dosen</h6>
                    <p class="text-muted small mb-4" style="font-size: 13px;">Kelola master data tenaga pengajar</p>
                    <a href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}" class="btn btn-outline-primary btn-sm px-4">Kelola</a>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover">
                    <div class="mb-3">
                        <div class="rounded-3 d-inline-flex p-3" style="background-color: #f0fdf4; color: #16a34a;">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1">Data Mahasiswa</h6>
                    <p class="text-muted small mb-4" style="font-size: 13px;">Kelola master data mahasiswa aktif</p>
                    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}" class="btn btn-outline-success btn-sm px-4" style="color: #16a34a; border-color: #16a34a;">Kelola</a>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover">
                    <div class="mb-3">
                        <div class="rounded-3 d-inline-flex p-3" style="background-color: #fefce8; color: #ca8a04;">
                            <i class="bi bi-building fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1">Data Jurusan</h6>
                    <p class="text-muted small mb-4" style="font-size: 13px;">Pengaturan program studi kampus</p>
                    <a href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}" class="btn btn-outline-warning btn-sm px-4" style="color: #ca8a04; border-color: #ca8a04;">Kelola</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover">
                    <div class="mb-3">
                        <div class="rounded-3 d-inline-flex p-3" style="background-color: #faf5ff; color: #9333ea;">
                            <i class="bi bi-book fs-3"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1">Mata Kuliah</h6>
                    <p class="text-muted small mb-4" style="font-size: 13px;">Daftar mata kuliah berjalan</p>
                    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}" class="btn btn-outline-primary btn-sm px-4" style="color: #9333ea; border-color: #9333ea;">Kelola</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-premium p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 p-3 me-3" style="background-color: #f0f9ff; color: #0284c7;">
                            <i class="bi bi-journal-bookmark-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jadwal Kelas</h6>
                            <p class="text-muted mb-2 small" style="font-size: 13px;">Lihat dan atur jadwal & kuota perkuliahan</p>
                            <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="text-decoration-none fw-bold small" style="color: #0284c7;">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-premium p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 p-3 me-3" style="background-color: #fff7ed; color: #ea580c;">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Kartu Rencana Studi</h6>
                            <p class="text-muted mb-2 small" style="font-size: 13px;">Pantau seluruh KRS & cetak laporan</p>
                            <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="text-decoration-none fw-bold small" style="color: #ea580c;">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-premium p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 p-3 me-3" style="background-color: #ecfdf5; color: #059669;">
                            <i class="bi bi-shield-lock fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Akun Pengguna</h6>
                            <p class="text-muted mb-2 small" style="font-size: 13px;">Kelola login & password pengguna</p>
                            <a href="{{ route('user.index') }}" class="text-decoration-none fw-bold small" style="color: #059669;">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif ($role === 'dosen')
        <!-- MENU KHUSUS DOSEN PA -->
        <div class="alert border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #eff6ff; border: 1px solid #bfdbfe !important; color: #1e3a8a;">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-4 me-3 text-primary"></i>
                <div>
                    <h6 class="fw-bold mb-1">Portal Dosen Pembimbing Akademik (PA)</h6>
                    <p class="mb-0 small" style="font-size: 13px;">Anda dapat memeriksa, menyetujui, atau menolak pengajuan Kartu Rencana Studi (KRS) dari mahasiswa yang berada di bawah bimbingan Anda.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-3 me-3" style="background-color: #fff7ed; color: #ea580c;">
                                <i class="bi bi-check2-square fs-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Persetujuan KRS</h6>
                                <p class="text-muted mb-0 small">Periksa dan validasi KRS mahasiswa bimbingan</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-warning fw-bold px-4" style="color: #ea580c; border-color: #ea580c;">
                            Buka <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-3 me-3" style="background-color: #eff6ff; color: #2563eb;">
                                <i class="bi bi-calendar-event fs-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Jadwal Perkuliahan</h6>
                                <p class="text-muted mb-0 small">Lihat jadwal kelas dan mata kuliah kampus</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-outline-primary fw-bold px-4">
                            Lihat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @elseif ($role === 'mahasiswa')
        <!-- MENU KHUSUS MAHASISWA -->
        <div class="alert border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #f0fdf4; border: 1px solid #bbf7d0 !important; color: #166534;">
            <div class="d-flex align-items-center">
                <i class="bi bi-mortarboard-fill fs-4 me-3" style="color: #16a34a;"></i>
                <div>
                    <h6 class="fw-bold mb-1">Portal Akademik Mahasiswa</h6>
                    <p class="mb-0 small" style="font-size: 13px;">Silakan lakukan pengisian Kartu Rencana Studi (KRS) pada masa pengajuan, atau pantau status persetujuan dari Dosen PA Anda.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-3 me-3" style="background-color: #f0fdf4; color: #16a34a;">
                                <i class="bi bi-file-earmark-plus-fill fs-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Pengajuan & Riwayat KRS</h6>
                                <p class="text-muted mb-0 small">Isi rencana studi & cetak bukti registrasi</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-success fw-bold px-4" style="background-color: #16a34a; border-color: #16a34a;">
                            Masuk <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-3 me-3" style="background-color: #f0f9ff; color: #0284c7;">
                                <i class="bi bi-calendar3 fs-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Jadwal Kelas Ditawarkan</h6>
                                <p class="text-muted mb-0 small">Lihat kuota kursi & jam perkuliahan</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-outline-info fw-bold px-4" style="color: #0284c7; border-color: #0284c7;">
                            Lihat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .transition-hover {
            transition: all 0.2s ease;
        }
        .transition-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.06), 0 4px 6px -2px rgba(0,0,0,0.02) !important;
            border-color: #cbd5e1 !important;
        }
    </style>
@endif

@endsection