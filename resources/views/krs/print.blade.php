<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak KRS - {{ $krs->mahasiswa->Fullname ?? '-' }} ({{ $krs->tahun_ajaran }} - {{ $krs->semester }})</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 20px 40px;
            font-size: 14px;
            line-height: 1.4;
        }
        .header-container {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header-container h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header-container h3 {
            margin: 5px 0 0 0;
            font-size: 16px;
        }
        .header-container p {
            margin: 5px 0 0 0;
            font-size: 12px;
            font-style: italic;
        }
        .doc-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        .data-table th {
            background-color: #f0f0f0;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
        }
        .signature-table td {
            text-align: center;
            vertical-align: top;
            width: 33%;
        }
        .sign-space {
            height: 70px;
        }
        .status-badge {
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #000;
            padding: 2px 6px;
            display: inline-block;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="no-print" style="margin-bottom: 20px; text-align: right; font-family: sans-serif;">
        <button onclick="window.print();" style="padding: 8px 16px; font-weight: bold; cursor: pointer; background: #0b497f; color: #fff; border: none; border-radius: 4px;">🖨️ Print Dokumen</button>
        <button onclick="window.close();" style="padding: 8px 16px; cursor: pointer; background: #ddd; border: none; border-radius: 4px; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header-container">
        <h2>Sistem Informasi Akademik (SIAKAD)</h2>
    </div>

    <div class="doc-title">Kartu Rencana Studi (KRS) Mahasiswa</div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Nama Lengkap</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $krs->mahasiswa->Fullname ?? '-' }}</td>
            <td width="18%"><strong>Tahun Ajaran</strong></td>
            <td width="2%">:</td>
            <td width="30%">{{ $krs->tahun_ajaran ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->NIM ?? '-' }}</td>
            <td><strong>Semester</strong></td>
            <td>:</td>
            <td>{{ $krs->semester ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jurusan / Prodi</strong></td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->jurusan->Nama_Jurusan ?? '-' }}</td>
            <td><strong>Total SKS Diambil</strong></td>
            <td>:</td>
            <td><strong>{{ $krs->total_sks ?? 0 }} SKS</strong></td>
        </tr>
        <tr>
            <td><strong>Dosen PA</strong></td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->dosen->Fullname ?? '-' }}</td>
            <td><strong>Status Approval</strong></td>
            <td>:</td>
            <td><span class="status-badge">{{ $krs->status ?? '-' }}</span></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Kode MK</th>
                <th width="30%">Nama Mata Kuliah</th>
                <th width="8%">SKS</th>
                <th width="25%">Dosen Pengampu</th>
                <th width="20%">Jadwal & Ruangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krs->detail as $index => $detail)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $detail->kelas->matakuliah->Kode_Mata_Kuliah ?? '-' }}</td>
                <td>{{ $detail->kelas->matakuliah->Nama_Mata_Kuliah ?? '-' }}</td>
                <td class="text-center">{{ $detail->kelas->matakuliah->SKS ?? 0 }}</td>
                <td>{{ $detail->kelas->dosen->Fullname ?? '-' }}</td>
                <td>{{ $detail->kelas->hari ?? '-' }}, {{ $detail->kelas->jam ?? '-' }} ({{ $detail->kelas->ruang_kelas ?? '-' }})</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada mata kuliah yang diregistrasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>



</body>
</html>
