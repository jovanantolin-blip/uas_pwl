@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
@php
    $isAdmin = Auth::check() && strtolower(Auth::user()->role) === 'admin';
@endphp
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-0">Data Mahasiswa</h3>
        <p class="text-muted small mb-0">Kelola master data mahasiswa dan pembimbing akademik (PA).</p>
    </div>
    @if($isAdmin)
    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'create']) }}" class="btn btn-primary-custom shadow-sm fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
    </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 bg-success text-white mb-4" role="alert" style="border-radius: 12px;">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card-premium shadow-sm">
    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIM</th>
                    <th width="25%">Nama Lengkap</th>
                    <th width="20%">Jurusan</th>
                    <th width="23%">Dosen PA</th>
                    @if($isAdmin)
                    <th width="12%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $index => $m)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold text-dark">{{ $m->NIM }}</td>
                    <td class="fw-bold text-primary">{{ $m->Fullname }}</td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1">
                            {{ $m->jurusan->Nama_Jurusan ?? '-' }}
                        </span>
                    </td>
                    <td>
                        @if($m->dosen)
                            <i class="bi bi-person-badge text-muted me-1"></i> {{ $m->dosen->Fullname }}
                        @else
                            <span class="text-muted fst-italic">Belum diset</span>
                        @endif
                    </td>
                    @if($isAdmin)
                    <td class="text-center">
                        <div class="d-flex justify-content-center action-btns gap-1">
                            <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'edit'], $m->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Data">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ action([App\Http\Controllers\MahasiswaController::class, 'destroy'], $m->id) }}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
                
                @if(count($mahasiswa) == 0)
                <tr>
                    <td colspan="{{ $isAdmin ? 6 : 5 }}" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data mahasiswa.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection