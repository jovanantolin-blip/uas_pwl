@extends('layouts.app')

@section('title', 'Detail KRS')

@section('content')
@php
    $canApprove = false;
    $user = Auth::user();
    $isDosen = $user && strtolower($user->role) === 'dosen';
    if ($user && strtolower($user->role) === 'admin') {
        $canApprove = true;
    } elseif ($user && strtolower($user->role) === 'dosen') {
        $myDosen = $user->dosen ?? \App\Models\Dosen::where('Fullname', $user->name)->first();
        if ($myDosen && ($myDosen->id === ($krs->mahasiswa->kode_dosen ?? null) || $krs->mahasiswa->kode_dosen == null)) {
            $canApprove = true;
        }
    }
@endphp
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div class="d-flex align-items-center">
        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm me-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <h3 class="fw-bold text-dark mb-0">Detail Kartu Rencana Studi</h3>
    </div>

    <!-- Aksi Persetujuan KRS -->
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted fw-bold me-1">Status KRS:</span>
        @if(strtolower($krs->status) == 'approved')
            <span class="badge bg-success px-3 py-2 fs-6 me-2"><i class="bi bi-check-circle me-1"></i>Approved</span>
        @elseif(strtolower($krs->status) == 'pending')
            <span class="badge bg-warning text-dark px-3 py-2 fs-6 me-2"><i class="bi bi-hourglass me-1"></i>Pending</span>
        @else
            <span class="badge bg-danger px-3 py-2 fs-6 me-2"><i class="bi bi-x-circle me-1"></i>{{ ucfirst($krs->status) }}</span>
        @endif

        @if($canApprove)
        <div class="btn-group shadow-sm">
            <form action="{{ route('krs.updateStatus', $krs->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Approved">
                <button type="submit" class="btn btn-success btn-sm fw-bold {{ strtolower($krs->status) == 'approved' ? 'disabled' : '' }}" title="Setujui KRS">
                    <i class="bi bi-check-lg me-1"></i> Approve
                </button>
            </form>
            <form action="{{ route('krs.updateStatus', $krs->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Pending">
                <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold {{ strtolower($krs->status) == 'pending' ? 'disabled' : '' }}" title="Jadikan Pending">
                    <i class="bi bi-hourglass me-1"></i> Pending
                </button>
            </form>
            <form action="{{ route('krs.updateStatus', $krs->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Rejected">
                <button type="submit" class="btn btn-danger btn-sm fw-bold {{ strtolower($krs->status) == 'rejected' ? 'disabled' : '' }}" title="Tolak KRS">
                    <i class="bi bi-x-lg me-1"></i> Reject
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 bg-success text-white mb-4" role="alert" style="border-radius: 8px;">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 8px;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 8px;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card-premium h-100 mb-0 shadow-sm">
            <div class="card-body-premium">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge me-2"></i>Data Mahasiswa</h5>
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td width="35%" class="text-muted">Nama Lengkap</td>
                        <td width="5%">:</td>
                        <td class="fw-bold">{{ $krs->mahasiswa->Fullname ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIM</td>
                        <td>:</td>
                        <td class="fw-bold">{{ $krs->mahasiswa->NIM ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">NISN</td>
                        <td>:</td>
                        <td class="fw-bold">{{ $krs->mahasiswa->NIDN ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dosen PA</td>
                        <td>:</td>
                        <td class="fw-bold text-success"><i class="bi bi-person-check me-1"></i>{{ $krs->mahasiswa->dosen->Fullname ?? 'Belum Ditentukan' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jurusan</td>
                        <td>:</td>
                        <td class="fw-bold text-primary"><i class="bi bi-building me-1"></i>{{ $krs->mahasiswa->jurusan->Nama_Jurusan ?? 'Belum Ditentukan' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 mt-4 mt-md-0">
        <div class="card-premium h-100 mb-0 shadow-sm">
            <div class="card-body-premium">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-info mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Akademik</h5>
                    @if(!$isDosen)
                    <a href="{{ action([App\Http\Controllers\KRSController::class, 'edit'], $krs->id) }}" class="btn btn-outline-secondary btn-sm fw-bold" title="Edit Header KRS">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    @endif
                </div>
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td width="35%" class="text-muted">Tahun Ajaran</td>
                        <td width="5%">:</td>
                        <td class="fw-bold">{{ $krs->tahun_ajaran }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Semester</td>
                        <td>:</td>
                        <td class="fw-bold text-capitalize">{{ $krs->semester }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total SKS</td>
                        <td>:</td>
                        <td class="fw-bold"><span class="badge bg-primary px-3 py-2 fs-6 shadow-sm">{{ $krs->total_sks }} SKS</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card-premium shadow-sm">
    <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="card-title-premium mb-0"><i class="bi bi-list-check me-2"></i>Daftar Mata Kuliah Diambil</h5>
        @if(!$isDosen)
        <button type="button" class="btn btn-primary-custom btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-circle me-1"></i> Tambah Mata Kuliah
        </button>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Kode MK</th>
                    <th width="22%">Mata Kuliah</th>
                    <th width="6%">SKS</th>
                    <th width="18%">Dosen Pengampu</th>
                    <th width="14%">Jadwal</th>
                    <th width="10%">Status</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($krs->detail as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="badge bg-secondary">{{ $k->kelas->matakuliah->Kode_Mata_Kuliah ?? '-' }}</span></td>
                    <td class="fw-bold text-primary">{{ $k->kelas->matakuliah->Nama_Mata_Kuliah ?? '-' }}</td>
                    <td><span class="badge bg-info text-dark fw-bold">{{ $k->kelas->matakuliah->SKS ?? 0 }} SKS</span></td>
                    <td>{{ $k->kelas->dosen->Fullname ?? '-' }}</td>
                    <td>{{ $k->kelas->hari ?? '-' }}, {{ $k->kelas->jam ?? '-' }}</td>
                    <td>
                        @if(strtolower($k->status) == 'approved')
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                        @elseif(strtolower($k->status) == 'rejected')
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                        @else
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>Pending</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($canApprove)
                        <div class="d-inline-flex gap-1 me-1">
                            <form action="{{ route('krs-detail.updateStatus', $k->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Approved">
                                <button type="submit" class="btn btn-sm {{ strtolower($k->status) == 'approved' ? 'btn-success fw-bold shadow-sm' : 'btn-outline-success' }}" title="Setujui Matkul ini">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                            </form>
                            <form action="{{ route('krs-detail.updateStatus', $k->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Rejected">
                                <button type="submit" class="btn btn-sm {{ strtolower($k->status) == 'rejected' ? 'btn-danger fw-bold shadow-sm' : 'btn-outline-danger' }}" title="Tolak Matkul ini">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            </form>
                        </div>
                        @endif
                        @if(!$isDosen)
                        <form action="{{ route('krs-detail.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata kuliah ini dari KRS?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus dari KRS">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
                
                @if(count($krs->detail) == 0)
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada mata kuliah yang diambil. Klik tombol <b>Tambah Mata Kuliah</b> di atas.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-labelledby="modalTambahKelasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom" style="padding: 16px 20px;">
                <h6 class="modal-title fw-bold text-dark mb-0" id="modalTambahKelasLabel"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Mata Kuliah / Kelas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('krs-detail.store') }}" method="POST">
                @csrf
                <input type="hidden" name="krs_id" value="{{ $krs->id }}">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Pilih Kelas / Mata Kuliah yang Tersedia</label>
                        <select name="kelas_id" class="form-select form-control-custom" required size="8" style="height: auto;">
                            <option value="" disabled selected>-- Pilih Kelas / Mata Kuliah --</option>
                            @foreach($kelas as $kls)
                                <option value="{{ $kls->id }}" class="py-2 border-bottom" {{ $kls->jumlah_mahasiswa >= $kls->jumlah_max ? 'disabled' : '' }}>
                                    [{{ $kls->kode_kelas }}] {{ $kls->mataKuliah->Nama_Mata_Kuliah ?? '-' }} ({{ $kls->mataKuliah->SKS ?? 0 }} SKS) — Dosen: {{ $kls->dosen->Fullname ?? '-' }} | Jadwal: {{ $kls->hari }}, {{ $kls->jam }} | Kuota: {{ $kls->jumlah_mahasiswa }}/{{ $kls->jumlah_max }} {{ $kls->jumlah_mahasiswa >= $kls->jumlah_max ? '(PENUH)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Pilih salah satu kelas dari daftar di atas lalu klik tombol Simpan.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary px-4 btn-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom px-4"><i class="bi bi-save me-1"></i> Simpan ke KRS</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection