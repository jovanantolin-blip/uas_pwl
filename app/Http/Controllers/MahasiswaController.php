<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mahasiswa.index', [
            'mahasiswa' => Mahasiswa::with(['jurusan', 'dosen', 'user'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create', [
            'jurusan' => Jurusan::all(),
            'dosen' => Dosen::all(),
            'users' => User::where('role', 'mahasiswa')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');

        Mahasiswa::create($data);

        return redirect()->action([MahasiswaController::class, 'index'])->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Mahasiswa::with(['jurusan', 'dosen', 'user'])->find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => Mahasiswa::findOrFail($id),
            'jurusan' => Jurusan::all(),
            'dosen' => Dosen::all(),
            'users' => User::where('role', 'mahasiswa')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->except('_token', 'id', '_method');

        Mahasiswa::find($id)->update($data);

        return redirect()->action([MahasiswaController::class, 'index'])->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Mahasiswa::find($id)->delete();

        return redirect()->action([MahasiswaController::class, 'index'])->with('success', 'Data Mahasiswa berhasil dihapus.');
    }    
}