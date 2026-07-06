@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
@php
    $isAdmin = Auth::check() && strtolower(Auth::user()->role) === 'admin';
@endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Daftar Mata Kuliah</h3>
        <p class="text-muted small mb-0">Katalog mata kuliah yang tersedia di lingkungan akademik kampus.</p>
    </div>
    @if($isAdmin)
    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'create']) }}" class="btn btn-primary-custom shadow-sm fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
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
                    <th width="12%">Kode</th>
                    <th width="35%">Mata Kuliah</th>
                    <th width="12%">SKS</th>
                    <th width="15%">Jurusan</th>
                    <th width="13%">Dosen</th>
                    @if($isAdmin)
                    <th width="8%" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($matakuliah as $index => $m)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="badge bg-secondary px-2 py-1">{{ $m->Kode_Mata_Kuliah }}</span></td>
                    <td class="fw-bold text-primary">{{ $m->Nama_Mata_Kuliah }}</td>
                    <td><span class="badge bg-info text-dark fw-bold px-2 py-1">{{ $m->SKS }} SKS</span></td>
                    <td>{{ $m->Jurusan_Id ?? '-' }}</td>
                    <td><i class="bi bi-person text-muted me-1"></i> {{ $m->Dosen_Id ?? '-' }}</td>
                    @if($isAdmin)
                    <td class="text-center">
                        <div class="d-flex justify-content-center action-btns gap-1">
                            <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'edit'], $m->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ action([App\Http\Controllers\MataKuliahController::class, 'destroy'], $m->id) }}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
                
                @if(count($matakuliah) == 0)
                <tr>
                    <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data mata kuliah.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection