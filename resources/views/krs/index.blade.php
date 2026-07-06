@extends('layouts.app')

@section('title', 'Kartu Rencana Studi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-0">Kartu Rencana Studi (KRS)</h3>
        <p class="text-muted small mb-0">Daftar riwayat dan pengajuan Kartu Rencana Studi.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('krs.printAll') }}" target="_blank" class="btn btn-outline-primary shadow-sm fw-bold">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </a>
        @if(!Auth::check() || strtolower(Auth::user()->role) !== 'dosen')
        <a href="{{ action([App\Http\Controllers\KRSController::class, 'create']) }}" class="btn btn-primary-custom shadow-sm fw-bold">
            <i class="bi bi-plus-lg me-1"></i> Input KRS
        </a>
        @endif
    </div>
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
                    <th width="12%">NIM</th>
                    <th width="25%">Nama Mahasiswa</th>
                    <th width="10%">T.A</th>
                    <th width="10%">Semester</th>
                    <th width="10%">Total SKS</th>
                    <th width="12%">Status</th>
                    <th width="16%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($krs as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->mahasiswa->NIM ?? '-' }}</td>
                    <td class="fw-bold text-primary">{{ $k->mahasiswa->Fullname ?? '-' }}</td>
                    <td>{{ $k->tahun_ajaran }}</td>
                    <td class="text-capitalize">{{ $k->semester }}</td>
                    <td><span class="badge bg-info text-dark fw-bold px-2 py-1">{{ $k->total_sks }} SKS</span></td>
                    <td>
                        @if(strtolower($k->status) == 'approved')
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                        @elseif(strtolower($k->status) == 'pending')
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>Pending</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>{{ ucfirst($k->status ?? 'Pending') }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center action-btns gap-1">
                            <a href="{{ action([App\Http\Controllers\KRSController::class, 'show'], $k->id) }}" class="btn btn-sm btn-outline-primary fw-bold" title="Kelola & Detail">
                                <i class="bi bi-folder2-open"></i> Detail
                            </a>
                            <a href="{{ route('krs.print', $k->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak KRS Ini">
                                <i class="bi bi-printer"></i>
                            </a>
                            <form action="{{ action([App\Http\Controllers\KRSController::class, 'destroy'], $k->id) }}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data KRS ini beserta seluruh kelas yang diambil?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus KRS">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if(count($krs) == 0)
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data KRS. Klik tombol <b>Input KRS</b> di atas.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection