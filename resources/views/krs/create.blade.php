@extends('layouts.app')

@section('title', 'Input KRS')

@section('content')
@php
    $user = Auth::user();
    $isMahasiswa = $user && strtolower($user->role) === 'mahasiswa';
    $myMahasiswa = null;
    if ($isMahasiswa) {
        $myMahasiswa = $user->mahasiswa ?? \App\Models\Mahasiswa::where('Fullname', $user->name)->first();
    }
@endphp

<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Buat Kartu Rencana Studi (KRS)</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        @if($isMahasiswa)
        <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); color: #0369a1;">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-3 me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Panduan Pengisian KRS</h6>
                    <p class="mb-0 small">Silakan pilih <b>Tahun Ajaran</b> dan <b>Semester</b> di bawah ini terlebih dahulu, lalu klik tombol <b>Buat Form KRS</b>. Setelah itu Anda akan diarahkan ke halaman pemilihan mata kuliah & jadwal kelas yang ingin diambil.</p>
                </div>
            </div>
        </div>
        @endif

        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium mb-0"><i class="bi bi-file-earmark-plus me-2"></i>Informasi Semester & Akademik</h5>
            </div>
            <div class="card-body-premium p-4">
                <form action="{{ action([App\Http\Controllers\KRSController::class, 'store']) }}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Mahasiswa <span class="text-danger">*</span></label>
                            @if($isMahasiswa && $myMahasiswa)
                                <input type="hidden" name="kode_mahasiswa" value="{{ $myMahasiswa->id }}">
                                <div class="form-control form-control-custom bg-light fw-bold text-primary d-flex align-items-center" style="cursor: not-allowed;">
                                    <i class="bi bi-person-badge-fill me-2 fs-5"></i> {{ $myMahasiswa->NIM }} - {{ $myMahasiswa->Fullname }} (Anda)
                                </div>
                                <small class="text-muted"><i class="bi bi-lock-fill me-1"></i>Data mahasiswa dikunci otomatis sesuai akun Anda.</small>
                            @else
                                <select name="kode_mahasiswa" class="form-select form-control-custom w-100" required>
                                    <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                                    @foreach ($mahasiswa as $m)
                                        <option value="{{ $m->id }}">{{ $m->NIM }} - {{ $m->Fullname }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" name="tahun_ajaran" class="form-control-custom w-100" value="2026/2027" placeholder="Cth: 2026/2027" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-select form-control-custom w-100" required>
                                <option value="" disabled selected>-- Pilih Semester --</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status Pengajuan</label>
                            @if($isMahasiswa)
                                <input type="hidden" name="status" value="Pending">
                                <div>
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm border border-warning">
                                        <i class="bi bi-hourglass-split me-1"></i> Pending (Menunggu Persetujuan Dosen PA)
                                    </span>
                                </div>
                            @else
                                <select name="status" class="form-select form-control-custom w-100" required>
                                    <option value="Pending" selected>Pending</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Declined">Declined</option>
                                </select>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total SKS Maksimal</label>
                            @if($isMahasiswa)
                                <input type="hidden" name="total_sks" value="24">
                                <div class="form-control form-control-custom bg-light fw-bold text-dark d-flex align-items-center" style="cursor: not-allowed;">
                                    <i class="bi bi-check2-circle text-success me-2 fs-5"></i> 24 SKS (Maksimal Standar)
                                </div>
                            @else
                                <input type="number" name="total_sks" class="form-control-custom w-100" value="24" required>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4 fw-bold shadow-sm">
                            <i class="bi bi-arrow-right-circle me-1"></i> Buat Form KRS & Pilih Matkul
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection