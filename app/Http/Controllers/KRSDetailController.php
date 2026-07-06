<?php

namespace App\Http\Controllers;

use App\Models\KRSDetail;
use Illuminate\Http\Request;

class KRSDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'krs_id' => 'required|exists:krs,id',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Cek duplikasi kelas di dalam KRS yang sama
        $exists = KRSDetail::where('krs_id', $request->krs_id)
            ->where('kelas_id', $request->kelas_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['kelas_id' => 'Mata kuliah / kelas ini sudah ditambahkan ke dalam KRS.']);
        }

        $kelas = \App\Models\Kelas::with('mataKuliah')->findOrFail($request->kelas_id);

        // 1. Cek kapasitas kuota kelas
        if ($kelas->jumlah_mahasiswa >= $kelas->jumlah_max) {
            return back()->withErrors(['kelas_id' => 'Gagal mengambil kelas: Kuota kelas ' . ($kelas->mataKuliah->Nama_Mata_Kuliah ?? '') . ' sudah penuh (' . $kelas->jumlah_max . ' mahasiswa).']);
        }

        // 2. Cek duplikasi Mata Kuliah & jadwal bentrok dalam satu KRS
        $existingClasses = KRSDetail::where('krs_id', $request->krs_id)
            ->with('kelas.mataKuliah')
            ->get();

        foreach ($existingClasses as $detail) {
            if ($detail->kelas && $detail->kelas->kode_mata_kuliah == $kelas->kode_mata_kuliah) {
                return back()->withErrors(['kelas_id' => 'Gagal mengambil kelas: Anda sudah memilih mata kuliah "' . ($kelas->mataKuliah->Nama_Mata_Kuliah ?? '') . '" pada kelas ' . $detail->kelas->kode_kelas . '. Tidak diperbolehkan mengambil mata kuliah yang sama dua kali dalam satu semester.']);
            }
            if ($detail->kelas && strtolower($detail->kelas->hari) === strtolower($kelas->hari) && $detail->kelas->jam === $kelas->jam) {
                return back()->withErrors(['kelas_id' => 'Jadwal bentrok! Kelas ini pada hari ' . ucfirst($kelas->hari) . ' jam ' . $kelas->jam . ' bentrok dengan mata kuliah ' . ($detail->kelas->mataKuliah->Nama_Mata_Kuliah ?? 'lain') . '.']);
            }
        }

        KRSDetail::create([
            'krs_id' => $request->krs_id,
            'kelas_id' => $request->kelas_id,
            'status' => 'Pending'
        ]);

        $kelas->increment('jumlah_mahasiswa');

        $this->updateTotalSks($request->krs_id);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    /**
     * Update status per mata kuliah dalam KRS.
     */
    public function updateStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $detail = KRSDetail::with('krs.mahasiswa')->findOrFail($id);
        
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user && strtolower($user->role) === 'dosen') {
            $dosenId = $detail->krs->mahasiswa->kode_dosen ?? null;
            $userDosenId = $user->dosen->id ?? null;
            if ($dosenId !== $userDosenId) {
                return back()->with('error', 'Akses ditolak: Anda bukan Dosen PA dari mahasiswa ini.');
            }
        }

        $detail->status = ucfirst(strtolower($request->status));
        $detail->save();

        return back()->with('success', 'Status mata kuliah berhasil diperbarui menjadi ' . $detail->status . '.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KRSDetail $kRSDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KRSDetail $kRSDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KRSDetail $kRSDetail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail = KRSDetail::with('kelas')->findOrFail($id);
        $krsId = $detail->krs_id;
        
        if ($detail->kelas && $detail->kelas->jumlah_mahasiswa > 0) {
            $detail->kelas->decrement('jumlah_mahasiswa');
        }

        $detail->delete();

        $this->updateTotalSks($krsId);

        return back()->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    /**
     * Kalkulasi otomatis total SKS pada tabel krs berdasarkan mata kuliah yang diambil.
     */
    private function updateTotalSks($krsId)
    {
        $krs = \App\Models\KRS::with('detail.kelas.mataKuliah')->find($krsId);
        if ($krs) {
            $totalSks = 0;
            foreach ($krs->detail as $detail) {
                if ($detail->kelas && $detail->kelas->mataKuliah) {
                    $totalSks += (int) $detail->kelas->mataKuliah->SKS;
                }
            }
            $krs->total_sks = $totalSks;
            $krs->save();
        }
    }
}