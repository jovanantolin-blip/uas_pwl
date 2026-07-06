@extends('layouts.app')

@section('title', 'Ubah Password & Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card-premium">
            <div class="card-header-premium d-flex justify-content-between align-items-center">
                <h6 class="card-title-premium mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Keamanan Akun & Ubah Password</h6>
            </div>
            <div class="card-body-premium p-4">
                <div class="mb-4 text-center">
                    <div class="rounded-circle d-inline-flex justify-content-center align-items-center mb-2" style="width: 64px; height: 64px; font-size: 24px; font-weight: 600; background-color: #eff6ff; color: #2563eb;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $user->name }}</h5>
                    <p class="text-muted small mb-2">{{ $user->email }}</p>
                    <span class="badge text-uppercase px-2 py-1" style="font-size: 10px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">{{ $user->role }}</span>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 bg-success text-white mb-4" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('profile.updatePassword') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="current_password" class="form-control form-control-custom border-start-0" placeholder="Masukkan password lama Anda" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="new_password" class="form-control form-control-custom border-start-0" placeholder="Minimal 6 karakter" required minlength="6">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-circle text-muted"></i></span>
                            <input type="password" name="new_password_confirmation" class="form-control form-control-custom border-start-0" placeholder="Ketik ulang password baru" required minlength="6">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-custom py-2 fw-bold">
                            <i class="bi bi-save me-2"></i>Simpan Password Baru
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary py-2 btn-custom">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
