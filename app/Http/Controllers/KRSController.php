<?php

namespace App\Http\Controllers;

use App\Models\KRS;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class KRSController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $query = KRS::with('mahasiswa');

        if ($user && strtolower($user->role) === 'mahasiswa') {
            if ($user->mahasiswa) {
                $query->where('kode_mahasiswa', $user->mahasiswa->id);
            } else {
                $query->whereHas('mahasiswa', function ($q) use ($user) {
                    $q->where('Fullname', $user->name);
                });
            }
        } elseif ($user && strtolower($user->role) === 'dosen') {
            $myDosen = $user->dosen ?? \App\Models\Dosen::where('Fullname', $user->name)->first();
            if ($myDosen) {
                $query->whereHas('mahasiswa', function ($q) use ($myDosen) {
                    $q->where('kode_dosen', $myDosen->id);
                });
            }
        }

        return view('krs.index', [
            'krs' => $query->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('krs.create', [
            'mahasiswa' => Mahasiswa::get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user && strtolower($user->role) === 'mahasiswa') {
            $myMahasiswa = $user->mahasiswa ?? \App\Models\Mahasiswa::where('Fullname', $user->name)->first();
            if ($myMahasiswa) {
                $data['kode_mahasiswa'] = $myMahasiswa->id;
            }
            $data['status'] = 'Pending';
            $data['total_sks'] = $data['total_sks'] ?? 24;
        } else {
            $data['total_sks'] = $data['total_sks'] ?? 24;
            $data['status'] = $data['status'] ?? 'Pending';
        }
        
        // Cek duplikasi: Apakah mahasiswa sudah punya KRS di Tahun Ajaran & Semester yang sama?
        if (!empty($data['kode_mahasiswa'])) {
            $existingKrs = KRS::where('kode_mahasiswa', $data['kode_mahasiswa'])
                ->where('tahun_ajaran', $data['tahun_ajaran'])
                ->where('semester', $data['semester'])
                ->first();

            if ($existingKrs) {
                return redirect()->route('krs.show', $existingKrs->id)->with('error', 'Peringatan: Anda sudah memiliki form KRS untuk Tahun Ajaran ' . $data['tahun_ajaran'] . ' Semester ' . ucfirst($data['semester']) . '. Tidak boleh membuat KRS ganda. Silakan kelola mata kuliah pada lembar KRS di bawah ini.');
            }
        }

        $krs = KRS::create($data);
        return redirect()->route('krs.show', $krs->id)->with('success', 'Formulir KRS berhasil dibuat! Silakan pilih mata kuliah pada tombol "Tambah Mata Kuliah" di bawah.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $krs = KRS::where('id', '=', $id)->with(['detail', 'mahasiswa', 'mahasiswa.dosen', 'mahasiswa.jurusan',
            'detail.kelas', 'detail.kelas.dosen', 'detail.kelas.matakuliah'])->firstOrFail();

        $kelas = Kelas::with(['mataKuliah', 'dosen'])->get();

        return view('krs.show', [
            'krs' => $krs,
            'kelas' => $kelas
        ]);
    }

    /**
     * Cetak Laporan KRS per Semester.
     */
    public function print($id)
    {
        $krs = KRS::where('id', '=', $id)->with(['detail', 'mahasiswa', 'mahasiswa.dosen', 'mahasiswa.jurusan',
            'detail.kelas', 'detail.kelas.dosen', 'detail.kelas.matakuliah'])->firstOrFail();

        return view('krs.print', [
            'krs' => $krs
        ]);
    }

    /**
     * Cetak Rekapitulasi Laporan Seluruh KRS / KRS Bimbingan.
     */
    public function printAll()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $query = KRS::with(['mahasiswa', 'mahasiswa.dosen', 'mahasiswa.jurusan', 'detail', 'detail.kelas', 'detail.kelas.matakuliah']);

        if ($user && strtolower($user->role) === 'mahasiswa') {
            if ($user->mahasiswa) {
                $query->where('kode_mahasiswa', $user->mahasiswa->id);
            } else {
                $query->whereHas('mahasiswa', function ($q) use ($user) {
                    $q->where('Fullname', $user->name);
                });
            }
        } elseif ($user && strtolower($user->role) === 'dosen') {
            $myDosen = $user->dosen ?? \App\Models\Dosen::where('Fullname', $user->name)->first();
            if ($myDosen) {
                $query->whereHas('mahasiswa', function ($q) use ($myDosen) {
                    $q->where('kode_dosen', $myDosen->id);
                });
            }
        }

        return view('krs.print_all', [
            'krsList' => $query->get(),
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $krs = KRS::findOrFail($id);
        return view('krs.edit', [
            'krs' => $krs,
            'mahasiswa' => Mahasiswa::get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $krs = KRS::findOrFail($id);
        $data = $request->except(['_token', '_method']);
        $krs->update($data);

        return redirect()->route('krs.show', $krs->id)->with('success', 'Data KRS berhasil diperbarui.');
    }

    /**
     * Update status persetujuan KRS.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected',
        ]);
        
        $krs = KRS::with('mahasiswa')->findOrFail($id);
        
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user && strtolower($user->role) === 'dosen') {
            $dosenId = $krs->mahasiswa->kode_dosen ?? null;
            $userDosenId = $user->dosen->id ?? null;
            if ($dosenId !== $userDosenId) {
                return back()->with('error', 'Akses ditolak: Anda bukan Dosen PA dari mahasiswa ini.');
            }
        }

        $krs->status = $request->status;
        $krs->save();

        // Ubah status semua detail kelas juga agar seragam
        foreach ($krs->detail as $detail) {
            $detail->status = $request->status;
            $detail->save();
        }

        return back()->with('success', 'Status KRS berhasil diperbarui menjadi ' . $request->status . '.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        KRS::find($id)->delete();
        return redirect()->route('krs.index')->with('success', 'Data KRS berhasil dihapus.');
    }
}