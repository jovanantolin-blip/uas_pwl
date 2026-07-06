@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Tambah Mata Kuliah</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-header-premium">
                <h5 class="card-title-premium">Informasi Mata Kuliah</h5>
            </div>
            <div class="card-body-premium">
                <form action="{{ action([App\Http\Controllers\MataKuliahController::class, 'store']) }}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">ID Jurusan</label>
                            <input type="number" name="Jurusan_Id" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Mata Kuliah</label>
                            <input type="text" name="Kode_Mata_Kuliah" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Nama Mata Kuliah</label>
                            <input type="text" name="Nama_Mata_Kuliah" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot SKS</label>
                            <input type="number" name="SKS" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ID Dosen Pengampu</label>
                            <input type="number" name="Dosen_Id" class="form-control-custom w-100" required>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary-custom px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection