<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekapitulasi Laporan KRS - SIAKAD</title>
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
        .info-header {
            margin-bottom: 15px;
            font-size: 14px;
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
        <button onclick="window.print();" style="padding: 8px 16px; font-weight: bold; cursor: pointer; background: #0b497f; color: #fff; border: none; border-radius: 4px;">🖨️ Print Laporan Rekap</button>
        <button onclick="window.close();" style="padding: 8px 16px; cursor: pointer; background: #ddd; border: none; border-radius: 4px; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header-container">
        <h2>Sistem Informasi Akademik (SIAKAD)</h2>
    </div>

    <div class="doc-title">
        @if($user && strtolower($user->role) === 'dosen')
            Rekapitulasi Laporan KRS Mahasiswa Bimbingan
        @elseif($user && strtolower($user->role) === 'mahasiswa')
            Rekapitulasi Riwayat KRS Mahasiswa
        @else
            Rekapitulasi Seluruh Kartu Rencana Studi (KRS)
        @endif
    </div>

    <div class="info-header">
        <strong>Dicetak oleh:</strong> {{ $user->name ?? 'Administrator' }} ({{ ucfirst($user->role ?? 'System') }}) — <strong>Tanggal:</strong> {{ date('d M Y, H:i') }}
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">NIM</th>
                <th width="20%">Nama Mahasiswa</th>
                <th width="14%">Jurusan & Semester</th>
                <th width="32%">Daftar Mata Kuliah Diambil</th>
                <th width="8%">Total SKS</th>
                <th width="12%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item->mahasiswa->NIM ?? '-' }}</td>
                <td><strong>{{ $item->mahasiswa->Fullname ?? '-' }}</strong></td>
                <td>
                    {{ $item->mahasiswa->jurusan->Nama_Jurusan ?? '-' }}<br>
                    <small style="color: #555;">{{ $item->semester ?? '-' }} ({{ $item->tahun_ajaran ?? '-' }})</small>
                </td>
                <td>
                    @if($item->detail && count($item->detail) > 0)
                        <ul style="margin: 0; padding-left: 15px; font-size: 13px;">
                            @foreach($item->detail as $dt)
                                <li style="margin-bottom: 3px;">
                                    <strong>[{{ $dt->kelas->matakuliah->Kode_Mata_Kuliah ?? '-' }}]</strong> {{ $dt->kelas->matakuliah->Nama_Mata_Kuliah ?? '-' }} 
                                    ({{ $dt->kelas->matakuliah->SKS ?? 0 }} SKS)
                                    @if($dt->status && strtolower($dt->status) != 'pending')
                                        — <span style="font-size: 11px; text-transform: uppercase; border: 1px solid #ccc; padding: 1px 4px; border-radius: 3px;">{{ $dt->status }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span style="color: #666; font-style: italic;">Belum ada mata kuliah yang diregistrasi</span>
                    @endif
                </td>
                <td class="text-center"><strong>{{ $item->total_sks ?? 0 }} SKS</strong></td>
                <td class="text-center">
                    <strong>{{ strtoupper($item->status ?? '-') }}</strong>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4">Belum ada data Kartu Rencana Studi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>



</body>
</html>
