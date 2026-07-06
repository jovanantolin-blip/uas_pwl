@extends('layouts.app')

@section('title', 'Edit KRS')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\KRSController::class, 'show'], $krs->id) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Edit Kartu Rencana Studi</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium">Edit Data Header KRS</h5>
            </div>
            <div class="card-body-premium">
                <form action="{{ action([App\Http\Controllers\KRSController::class, 'update'], $krs->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Mahasiswa</label>
                            <select name="kode_mahasiswa" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach ($mahasiswa as $m)
                                    <option value="{{ $m->id }}" {{ $krs->kode_mahasiswa == $m->id ? 'selected' : '' }}>{{ $m->NIM }} - {{ $m->Fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control-custom w-100" value="{{ $krs->tahun_ajaran }}" placeholder="Cth: 2026/2027" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Semester</label>
                            <select name="semester" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Semester --</option>
                                <option value="ganjil" {{ strtolower($krs->semester) == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="genap" {{ strtolower($krs->semester) == 'genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status Pengajuan</label>
                            <select name="status" class="form-control-custom w-100" required>
                                <option value="Pending" {{ strcasecmp($krs->status, 'Pending') == 0 ? 'selected' : '' }}>Pending</option>
                                <option value="Approved" {{ strcasecmp($krs->status, 'Approved') == 0 ? 'selected' : '' }}>Approved</option>
                                <option value="Rejected" {{ strcasecmp($krs->status, 'Rejected') == 0 ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total SKS (Dihitung Otomatis)</label>
                            <input type="number" name="total_sks" class="form-control-custom w-100 bg-light" value="{{ $krs->total_sks }}" readonly>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'show'], $krs->id) }}" class="btn btn-outline-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
