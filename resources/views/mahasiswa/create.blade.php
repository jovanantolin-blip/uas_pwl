@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Tambah Mahasiswa</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium mb-0"><i class="bi bi-person-plus me-2"></i>Informasi Mahasiswa</h5>
            </div>
            <div class="card-body-premium p-4">
                <form action="{{ action([App\Http\Controllers\MahasiswaController::class, 'store']) }}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="Fullname" class="form-control-custom w-100" placeholder="Masukkan nama lengkap mahasiswa..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIM (Nomor Induk Mahasiswa) <span class="text-danger">*</span></label>
                            <input type="text" name="NIM" class="form-control-custom w-100" placeholder="Contoh: 2024001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIDN / NISN <span class="text-danger">*</span></label>
                            <input type="text" name="NIDN" class="form-control-custom w-100" placeholder="Contoh: 1234567890" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="Tempat_Lahir" class="form-control-custom w-100" placeholder="Contoh: Jakarta" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="Tanggal_Lahir" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="Alamat" class="form-control-custom w-100" rows="3" placeholder="Masukkan alamat domisili..." required></textarea>
                        </div>

                        <div class="col-md-12 mt-4">
                            <hr class="text-muted">
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-mortarboard me-2"></i>Informasi Akademik</h6>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Jurusan / Program Studi <span class="text-danger">*</span></label>
                            <select name="Jurusan_id" class="form-select form-control-custom w-100" required>
                                <option value="" selected disabled>-- Pilih Jurusan --</option>
                                @foreach($jurusan as $j)
                                    <option value="{{ $j->id }}">{{ $j->Nama_Jurusan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Dosen Pembimbing Akademik (Dosen PA)</label>
                            <select name="kode_dosen" class="form-select form-control-custom w-100">
                                <option value="">-- Tidak ada / Belum diset --</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id }}">{{ $d->Fullname }} (NIP: {{ $d->NIP }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary-custom px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection