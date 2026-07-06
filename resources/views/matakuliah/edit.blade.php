@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Edit Mata Kuliah</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-header-premium">
                <h5 class="card-title-premium">Update Informasi Mata Kuliah</h5>
            </div>
            <div class="card-body-premium">
                <form action="{{ action([App\Http\Controllers\MataKuliahController::class, 'update'], $matakuliah->id ?? '') }}" method="post">
                    @csrf
                    @if(isset($matakuliah)) <input type="hidden" name="id" value="{{$matakuliah->id}}"> @endif
                    <input type="hidden" name="_method" value="PUT">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">ID Jurusan</label>
                            <input type="number" name="Jurusan_Id" class="form-control-custom w-100" value="{{ $matakuliah->Jurusan_Id ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Mata Kuliah</label>
                            <input type="text" name="Kode_Mata_Kuliah" class="form-control-custom w-100" value="{{ $matakuliah->Kode_Mata_Kuliah ?? '' }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Nama Mata Kuliah</label>
                            <input type="text" name="Nama_Mata_Kuliah" class="form-control-custom w-100" value="{{ $matakuliah->Nama_Mata_Kuliah ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot SKS</label>
                            <input type="number" name="SKS" class="form-control-custom w-100" value="{{ $matakuliah->SKS ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ID Dosen Pengampu</label>
                            <input type="number" name="Dosen_Id" class="form-control-custom w-100" value="{{ $matakuliah->Dosen_Id ?? '' }}" required>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary-custom px-4">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection