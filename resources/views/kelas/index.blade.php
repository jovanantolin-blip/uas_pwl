@extends('layouts.app')

@section('title', 'Jadwal Perkuliahan')

@section('content')
@if ($role === 'mahasiswa')
    <!-- TAMPILAN KHUSUS MAHASISWA (JADWAL KELAS DISETUJUI) -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check text-success me-2"></i>Jadwal Kuliah Saya</h4>
            <p class="text-muted small mb-0">Daftar jadwal kelas dari mata kuliah yang telah disetujui (Approved) pada KRS Anda.</p>
        </div>
        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-success btn-sm px-3 fw-bold">
            <i class="bi bi-file-earmark-text me-1"></i> Lihat KRS Saya
        </a>
    </div>

    <div class="card-premium mb-5">
        <div class="table-responsive">
            <table class="table table-premium mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Kode Kelas</th>
                        <th width="28%">Mata Kuliah</th>
                        <th width="22%">Dosen Pengampu</th>
                        <th width="13%">Ruang</th>
                        <th width="20%">Hari & Jam</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($myKelas as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-success-subtle text-success border border-success px-2 py-1 fw-bold">{{ $k->kode_kelas }}</span></td>
                        <td class="fw-bold text-dark">{{ $k->mataKuliah->Nama_Mata_Kuliah ?? '-' }}</td>
                        <td><i class="bi bi-person-fill text-muted me-1"></i> {{ $k->dosen->Fullname ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border px-2 py-1">{{ $k->ruang_kelas }}</span></td>
                        <td class="fw-bold text-primary"><i class="bi bi-clock me-1"></i> {{ $k->hari }}, {{ $k->jam }}</td>
                    </tr>
                    @endforeach
                    
                    @if(count($myKelas) == 0)
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-warning"></i>
                            <h6 class="fw-bold text-dark">Belum Ada Jadwal Kuliah Disetujui</h6>
                            <p class="small mb-3">Anda belum memiliki mata kuliah yang berstatus Approved di KRS semester ini.</p>
                            <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-sm btn-primary-custom px-4">Buka Pengajuan KRS</a>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

@elseif ($role === 'dosen')
    <!-- TAMPILAN KHUSUS DOSEN (JADWAL MENGAJAR) -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-person-video3 text-primary me-2"></i>Jadwal Mengajar Saya</h4>
            <p class="text-muted small mb-0">Daftar kelas dan jadwal perkuliahan di mana Anda ditugaskan sebagai Dosen Pengampu.</p>
        </div>
        <span class="badge bg-primary px-3 py-2 fs-6"><i class="bi bi-briefcase me-1"></i> Total: {{ count($myKelas) }} Kelas Mengajar</span>
    </div>

    <div class="card-premium mb-5">
        <div class="table-responsive">
            <table class="table table-premium mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Kode Kelas</th>
                        <th width="30%">Mata Kuliah</th>
                        <th width="15%">Ruang</th>
                        <th width="22%">Hari & Jam Kuliah</th>
                        <th width="16%" class="text-center">Kapasitas Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($myKelas as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 fw-bold">{{ $k->kode_kelas }}</span></td>
                        <td class="fw-bold text-dark">{{ $k->mataKuliah->Nama_Mata_Kuliah ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border px-2 py-1">{{ $k->ruang_kelas }}</span></td>
                        <td class="fw-bold text-primary"><i class="bi bi-clock-history me-1"></i> {{ $k->hari }}, {{ $k->jam }}</td>
                        <td class="text-center">
                            @php
                                $isFull = $k->jumlah_mahasiswa >= $k->jumlah_max;
                            @endphp
                            <span class="badge {{ $isFull ? 'bg-danger' : 'bg-success' }} px-3 py-2">
                                <i class="bi bi-people-fill me-1"></i> {{ $k->jumlah_mahasiswa ?? 0 }} / {{ $k->jumlah_max ?? 0 }} Mahasiswa
                            </span>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if(count($myKelas) == 0)
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                            <h6 class="fw-bold text-dark">Belum Ada Jadwal Mengajar</h6>
                            <p class="small mb-0">Belum ada kelas yang dialokasikan dengan nama Anda sebagai dosen pengampu pada semester ini.</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@else
    <!-- TAMPILAN KHUSUS ADMINISTRATOR (KELOLA SELURUH KELAS) -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Manajemen Jadwal & Kelas</h4>
            <p class="text-muted small mb-0">Kelola pembukaan kelas, alokasi ruang, dan kapasitas kursi perkuliahan.</p>
        </div>
        <a href="{{ action([App\Http\Controllers\KelasController::class, 'create']) }}" class="btn btn-primary-custom shadow-sm fw-bold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas Baru
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 bg-success text-white mb-4" role="alert" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card-premium">
        <div class="table-responsive">
            <table class="table table-premium mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Kode Kelas</th>
                        <th width="24%">Mata Kuliah</th>
                        <th width="20%">Dosen Pengampu</th>
                        <th width="10%">Ruang</th>
                        <th width="15%">Jadwal</th>
                        <th width="8%">Kapasitas</th>
                        <th width="6%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kelas as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-info text-dark fw-bold px-2 py-1">{{ $k->kode_kelas }}</span></td>
                        <td class="fw-bold text-primary">{{ $k->mataKuliah->Nama_Mata_Kuliah ?? '-' }}</td>
                        <td><i class="bi bi-person text-muted me-1"></i> {{ $k->dosen->Fullname ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border px-2 py-1">{{ $k->ruang_kelas }}</span></td>
                        <td class="fw-bold text-dark"><i class="bi bi-clock me-1"></i> {{ $k->hari }}, {{ $k->jam }}</td>
                        <td class="text-center">
                            @php
                                $isFull = $k->jumlah_mahasiswa >= $k->jumlah_max;
                            @endphp
                            <span class="badge {{ $isFull ? 'bg-danger' : 'bg-success-subtle text-success border border-success' }} px-2 py-1">
                                {{ $k->jumlah_mahasiswa ?? 0 }} / {{ $k->jumlah_max ?? 0 }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center action-btns">
                                <form action="{{ action([App\Http\Controllers\KelasController::class, 'destroy'], $k->id) }}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                    @csrf
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Kelas">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if(count($kelas) == 0)
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data jadwal kelas. Klik tombol <b>Tambah Kelas Baru</b> di atas.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection