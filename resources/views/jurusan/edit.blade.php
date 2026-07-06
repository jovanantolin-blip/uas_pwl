@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Edit Jurusan</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-premium">
            <div class="card-header-premium">
                <h5 class="card-title-premium">Update Informasi Jurusan</h5>
            </div>
            <div class="card-body-premium">
                <form action="{{ action([App\Http\Controllers\JurusanController::class, 'update'], $jurusan->id ?? '') }}" method="post">
                    @csrf
                    @if(isset($jurusan)) <input type="hidden" name="id" value="{{$jurusan->id}}"> @endif
                    <input type="hidden" name="_method" value="PUT">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Kode Jurusan</label>
                            <input type="text" name="Kode_Jurusan" class="form-control-custom w-100" value="{{ $jurusan->Kode_Jurusan ?? '' }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Nama Jurusan</label>
                            <input type="text" name="Nama_Jurusan" class="form-control-custom w-100" value="{{ $jurusan->Nama_Jurusan ?? '' }}" required>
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