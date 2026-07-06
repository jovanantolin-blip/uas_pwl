@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="d-flex align-items-center position-relative mb-4">
    <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <h3 class="fw-bold text-dark mb-0 position-absolute start-50 translate-middle-x">Tambah Kelas</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-header-premium">
                <h5 class="card-title-premium">Informasi Kelas</h5>
            </div>
            <div class="card-body-premium">
                <form action="{{ action([App\Http\Controllers\KelasController::class, 'store']) }}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Kelas</label>
                            <input type="text" name="kode_kelas" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mata Kuliah</label>
                            <select name="kode_mata_kuliah" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($mataKuliah as $mk)
                                    <option value="{{ $mk->id }}">{{ $mk->Nama_Mata_Kuliah }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dosen Pengajar</label>
                            <select name="kode_dosen" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->id }}">{{ $d->Fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach ($hari as $h)
                                    <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam</label>
                            <select name="jam" class="form-control-custom w-100" required>
                                <option value="">-- Pilih Jam --</option>
                                @foreach ($jam as $j)
                                    <option value="{{ $j }}">{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ruangan</label>
                            <input type="text" name="ruang_kelas" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Max Mahasiswa</label>
                            <input type="number" name="jumlah_max" class="form-control-custom w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Semester</label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="semester" id="ganjil" value="ganjil" required>
                                <label class="form-check-label" for="ganjil">Ganjil</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="semester" id="genap" value="genap" required>
                                <label class="form-check-label" for="genap">Genap</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary-custom px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection