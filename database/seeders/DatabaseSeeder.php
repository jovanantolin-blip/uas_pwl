<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jurusan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Kelas;
use App\Models\KRS;
use App\Models\KRSDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userAdmin = User::create([
            'name' => 'Admin SIAKAD',
            'email' => 'admin@itbss.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $userBudi = User::create([
            'name' => 'Budi Hermansyah, S.T., M.Kom.',
            'email' => 'budi@itbss.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        $userSiti = User::create([
            'name' => 'Siti Narti, S.T., M.TI.',
            'email' => 'siti@itbss.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        $userPratama = User::create([
            'name' => 'Andi Putra',
            'email' => 'andi@itbss.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        $userRina = User::create([
            'name' => 'Rina Liejaya',
            'email' => 'rina@itbss.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        // 2. Seed Data Jurusan
        $jurusanSTI = Jurusan::create([
            'Kode_Jurusan' => 'STI',
            'Nama_Jurusan' => 'Sistem Dan Teknologi Informasi',
        ]);

        $jurusanBD = Jurusan::create([
            'Kode_Jurusan' => 'BD',
            'Nama_Jurusan' => 'Bisnis Digital',
        ]);

        // 3. Seed Data Dosen
        $dosenBudi = Dosen::create([
            'user_id' => $userBudi->id,
            'Fullname' => 'Budi Hermansyah, S.T., M.Kom.',
            'NIP' => '197001012000031001',
            'NIDN' => '0001017001',
            'Pendidikan_Terakhir' => 'S3 - Ilmu Komputer',
            'Jurusan_id' => $jurusanSTI->id,
            'Tempat_Lahir' => 'Jakarta',
            'Tanggal_Lahir' => '1970-01-01',
            'Alamat' => 'Jl. Pahlawan No 12',
        ]);

        $dosenSiti = Dosen::create([
            'user_id' => $userSiti->id,
            'Fullname' => 'Siti Narti, S.T., M.TI.',
            'NIP' => '197502022005012002',
            'NIDN' => '0002027502',
            'Pendidikan_Terakhir' => 'S3 - Teknik Elektro',
            'Jurusan_id' => $jurusanSTI->id,
            'Tempat_Lahir' => 'Bandung',
            'Tanggal_Lahir' => '1975-02-02',
            'Alamat' => 'Jl. Dago No. 25',
        ]);

        $mhsAndi = Mahasiswa::create([
            'user_id' => $userPratama->id,
            'Fullname' => 'Andi Putra',
            'NIM' => '2024001',
            'NIDN' => '0012345678',
            'jurusan_id' => $jurusanSTI->id,
            'kode_dosen' => $dosenBudi->id,
            'Tempat_Lahir' => 'Surabaya',
            'Tanggal_Lahir' => '2004-05-10',
            'Alamat' => 'Jl. Merdeka No. 45',
        ]);

        $mhsRina = Mahasiswa::create([
            'user_id' => $userRina->id,
            'Fullname' => 'Rina Liejaya',
            'NIM' => '2024002',
            'NIDN' => '0012345679', 
            'jurusan_id' => $jurusanBD->id,
            'kode_dosen' => $dosenSiti->id,
            'Tempat_Lahir' => 'Yogyakarta',
            'Tanggal_Lahir' => '2004-08-15',
            'Alamat' => 'Jl. Malioboro No. 12',
        ]);

        // 5. Seed Data Mata Kuliah
        $mkPWL = MataKuliah::create([
            'Jurusan_Id' => $jurusanSTI->id,
            'Kode_Mata_Kuliah' => 'PWL-101',
            'Nama_Mata_Kuliah' => 'Pemrograman Web Lanjut',
            'SKS' => 3,
            'Dosen_Id' => $dosenBudi->id,
        ]);

        $mkBD = MataKuliah::create([
            'Jurusan_Id' => $jurusanSTI->id,
            'Kode_Mata_Kuliah' => 'BD-102',
            'Nama_Mata_Kuliah' => 'Basis Data Lanjut',
            'SKS' => 3,
            'Dosen_Id' => $dosenSiti->id,
        ]);

        $mkSD = MataKuliah::create([
            'Jurusan_Id' => $jurusanSTI->id,
            'Kode_Mata_Kuliah' => 'SD-103',
            'Nama_Mata_Kuliah' => 'Struktur Data & Algoritma',
            'SKS' => 4,
            'Dosen_Id' => $dosenBudi->id,
        ]);

        $mkSO = MataKuliah::create([
            'Jurusan_Id' => $jurusanSTI->id,
            'Kode_Mata_Kuliah' => 'SO-104',
            'Nama_Mata_Kuliah' => 'Sistem Operasi',
            'SKS' => 2,
            'Dosen_Id' => $dosenSiti->id,
        ]);

        // 6. Seed Data Kelas
        $kelasPWL = Kelas::create([
            'kode_kelas' => 'TI-A',
            'kode_mata_kuliah' => $mkPWL->id,
            'kode_dosen' => $dosenBudi->id,
            'hari' => 'senin',
            'jam' => '07:00 - 08:40',
            'tahun_ajaran' => '2026/2027',
            'ruang_kelas' => 'Lab Komputer 1',
            'jumlah_max' => 40,
            'jumlah_mahasiswa' => 1,
            'semester' => 'ganjil',
        ]);

        $kelasBD = Kelas::create([
            'kode_kelas' => 'TI-A',
            'kode_mata_kuliah' => $mkBD->id,
            'kode_dosen' => $dosenSiti->id,
            'hari' => 'selasa',
            'jam' => '08:50 - 11:30',
            'tahun_ajaran' => '2026/2027',
            'ruang_kelas' => 'Ruang Teori 201',
            'jumlah_max' => 40,
            'jumlah_mahasiswa' => 1,
            'semester' => 'ganjil',
        ]);

        $kelasSD = Kelas::create([
            'kode_kelas' => 'TI-B',
            'kode_mata_kuliah' => $mkSD->id,
            'kode_dosen' => $dosenBudi->id,
            'hari' => 'rabu',
            'jam' => '12:30 - 14:10',
            'tahun_ajaran' => '2026/2027',
            'ruang_kelas' => 'Ruang Teori 202',
            'jumlah_max' => 40,
            'jumlah_mahasiswa' => 0,
            'semester' => 'ganjil',
        ]);

        $krsAndi = KRS::create([
            'kode_mahasiswa' => $mhsAndi->id,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'ganjil',
            'status' => 'approved',
            'total_sks' => 21,
        ]);

        KRSDetail::create([
            'krs_id' => $krsAndi->id,
            'kelas_id' => $kelasPWL->id,
            'status' => 'approved',
        ]);

        KRSDetail::create([
            'krs_id' => $krsAndi->id,
            'kelas_id' => $kelasBD->id,
            'status' => 'approved',
        ]);
    }
}
