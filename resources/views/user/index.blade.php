@extends('layouts.app')

@section('title', 'Master Data Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Master Data Pengguna</h3>
        <p class="text-muted mb-0">Kelola akun administrator, dosen, dan mahasiswa yang memiliki akses login.</p>
    </div>
    <a href="{{ route('user.create') }}" class="btn btn-primary-custom fw-bold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Akun Baru
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 bg-success text-white mb-4" role="alert" style="border-radius: 12px;">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 12px;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card-premium shadow-sm">
    <div class="card-header-premium d-flex justify-content-between align-items-center">
        <h5 class="card-title-premium mb-0"><i class="bi bi-people-fill me-2"></i>Daftar Akun Pengguna</h5>
        <span class="badge bg-light text-primary px-3 py-2 fw-bold" style="border-radius: 20px;">Total: {{ count($users) }} Akun</span>
    </div>
    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Nama Lengkap</th>
                    <th width="30%">Alamat Email</th>
                    <th width="15%" class="text-center">Role</th>
                    <th width="15%">Terdaftar Pada</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $u)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold text-dark">
                        <div class="d-flex align-items-center">
                            {{ $u->name }}
                        </div>
                    </td>
                    <td class="text-muted">{{ $u->email }}</td>
                    <td class="text-center">
                        @if($u->role == 'admin')
                            <span class="badge bg-danger px-3 py-1 text-uppercase">{{ $u->role }}</span>
                        @elseif($u->role == 'dosen')
                            <span class="badge bg-success px-3 py-1 text-uppercase">{{ $u->role }}</span>
                        @else
                            <span class="badge bg-info text-dark px-3 py-1 text-uppercase">{{ $u->role }}</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('user.edit', $u->id) }}" class="btn btn-outline-primary btn-sm" title="Edit Akun">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            @if(auth()->id() !== $u->id)
                            <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Akun">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
