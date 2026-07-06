@extends('layouts.app')

@section('title', 'Tambah Akun Pengguna')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ route('user.index') }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Tambah Akun Pengguna</h3>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium">
                <h5 class="card-title-premium mb-0"><i class="bi bi-person-plus-fill me-2"></i>Informasi Akun Baru</h5>
            </div>
            <div class="card-body-premium p-4">
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-custom" value="{{ old('name') }}" placeholder="Contoh: Dr. Budi Santoso" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-custom" value="{{ old('email') }}" placeholder="Contoh: budi@siakad.ac.id" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select form-control-custom" required>
                            <option value="" disabled selected>-- Pilih Role --</option>
                            <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator (Admin)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Password Default <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Minimal 6 karakter" required minlength="6">
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('user.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4 fw-bold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
