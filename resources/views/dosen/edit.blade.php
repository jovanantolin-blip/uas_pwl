@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Edit Dosen</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium mb-0"><i class="bi bi-pencil-square me-2"></i>Update Informasi Dosen</h5>
            </div>
            <div class="card-body-premium p-4">
                <form action="{{ action([App\Http\Controllers\DosenController::class, 'update'], $dosen->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $dosen->id }}">
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Lengkap beserta Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="Fullname" class="form-control-custom w-100" value="{{ $dosen->Fullname }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIP (Nomor Induk Pegawai) <span class="text-danger">*</span></label>
                            <input type="text" name="NIP" class="form-control-custom w-100" value="{{ $dosen->NIP }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIDN (Nomor Induk Dosen Nasional) <span class="text-danger">*</span></label>
                            <input type="text" name="NIDN" class="form-control-custom w-100" value="{{ $dosen->NIDN }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="Tempat_Lahir" class="form-control-custom w-100" value="{{ $dosen->Tempat_Lahir }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="Tanggal_Lahir" class="form-control-custom w-100" value="{{ $dosen->Tanggal_Lahir }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="Alamat" class="form-control-custom w-100" rows="3" required>{{ $dosen->Alamat }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Pendidikan Terakhir <span class="text-danger">*</span></label>
                            <input type="text" name="Pendidikan_Terakhir" class="form-control-custom w-100" value="{{ $dosen->Pendidikan_Terakhir }}" required>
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