@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Edit Mahasiswa</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium mb-0"><i class="bi bi-pencil-square me-2"></i>Update Informasi Mahasiswa</h5>
            </div>
            <div class="card-body-premium p-4">
                <form action="{{ action([App\Http\Controllers\MahasiswaController::class, 'update'], $mahasiswa->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $mahasiswa->id }}">
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="Fullname" class="form-control-custom w-100" value="{{ $mahasiswa->Fullname }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIM (Nomor Induk Mahasiswa) <span class="text-danger">*</span></label>
                            <input type="text" name="NIM" class="form-control-custom w-100" value="{{ $mahasiswa->NIM }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIDN / NISN <span class="text-danger">*</span></label>
                            <input type="text" name="NIDN" class="form-control-custom w-100" value="{{ $mahasiswa->NIDN }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="Tempat_Lahir" class="form-control-custom w-100" value="{{ $mahasiswa->Tempat_Lahir }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="Tanggal_Lahir" class="form-control-custom w-100" value="{{ $mahasiswa->Tanggal_Lahir }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="Alamat" class="form-control-custom w-100" rows="3" required>{{ $mahasiswa->Alamat }}</textarea>
                        </div>

                        <div class="col-md-12 mt-4">
                            <hr class="text-muted">
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-mortarboard me-2"></i>Informasi Akademik</h6>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Jurusan / Program Studi <span class="text-danger">*</span></label>
                            <select name="Jurusan_id" class="form-select form-control-custom w-100" required>
                                <option value="" disabled>-- Pilih Jurusan --</option>
                                @foreach($jurusan as $j)
                                    <option value="{{ $j->id }}" {{ ($mahasiswa->Jurusan_id == $j->id) ? 'selected' : '' }}>{{ $j->Nama_Jurusan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Dosen Pembimbing Akademik (Dosen PA)</label>
                            <select name="kode_dosen" class="form-select form-control-custom w-100">
                                <option value="">-- Tidak ada / Belum diset --</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id }}" {{ ($mahasiswa->kode_dosen == $d->id) ? 'selected' : '' }}>{{ $d->Fullname }} (NIP: {{ $d->NIP }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary-custom px-4 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection