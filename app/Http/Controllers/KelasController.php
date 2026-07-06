<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $role = $user ? strtolower($user->role) : '';
        $myKelas = collect();
        $allKelas = Kelas::with(['dosen', 'mataKuliah'])->get();

        if ($role === 'mahasiswa') {
            $myMahasiswa = $user->mahasiswa ?? \App\Models\Mahasiswa::where('Fullname', $user->name)->first();
            if ($myMahasiswa) {
                $approvedIds = \App\Models\KRSDetail::where('status', 'Approved')
                    ->whereHas('krs', function ($q) use ($myMahasiswa) {
                        $q->where('kode_mahasiswa', $myMahasiswa->id);
                    })->pluck('kelas_id');
                $myKelas = Kelas::with(['dosen', 'mataKuliah'])->whereIn('id', $approvedIds)->get();
            }
        } elseif ($role === 'dosen') {
            $myDosen = $user->dosen ?? \App\Models\Dosen::where('Fullname', $user->name)->first();
            if ($myDosen) {
                $myKelas = Kelas::with(['dosen', 'mataKuliah'])->where('kode_dosen', $myDosen->id)->get();
            }
        }

        return view('kelas.index', [
            'kelas' => $allKelas,
            'myKelas' => $myKelas,
            'role' => $role
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelas.create', [
            'dosen' => Dosen::get(),
            'mataKuliah'=> MataKuliah::get(),
            'hari' => Kelas::ListHari(),
            'jam' => Kelas::ListJam(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');

        Kelas::create($data);

        return redirect()->action([KelasController::class, 'index']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Kelas $kelas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Kelas::find($id)->delete();

        return redirect()->action([KelasController::class, 'index']);
    }
}