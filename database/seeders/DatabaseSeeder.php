<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@akademik.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
            ]
        );

        $jurusans = [
            ['nama_jurusan' => 'Teknik Informatika', 'akreditasi' => 'A'],
            ['nama_jurusan' => 'Sistem Informasi', 'akreditasi' => 'A'],
            ['nama_jurusan' => 'Teknik Elektro', 'akreditasi' => 'B'],
        ];

        foreach ($jurusans as $j) {
            Jurusan::firstOrCreate(['nama_jurusan' => $j['nama_jurusan']], $j);
        }

        $ti = Jurusan::where('nama_jurusan', 'Teknik Informatika')->first();
        $si = Jurusan::where('nama_jurusan', 'Sistem Informasi')->first();

        Mahasiswa::firstOrCreate(['nim' => '123456789'], ['nama' => 'Mahasiswa Contoh', 'id_jurusan' => $ti->id_jurusan]);
        Mahasiswa::firstOrCreate(['nim' => '987654321'], ['nama' => 'Budi Santoso', 'id_jurusan' => $si->id_jurusan]);
        Mahasiswa::firstOrCreate(['nim' => '111222333'], ['nama' => 'Siti Rahayu', 'id_jurusan' => $ti->id_jurusan]);

        Matakuliah::firstOrCreate(['nama_matakuliah' => 'Algoritma dan Pemrograman'], ['sks' => 3, 'id_jurusan' => $ti->id_jurusan]);
        Matakuliah::firstOrCreate(['nama_matakuliah' => 'Struktur Data'], ['sks' => 3, 'id_jurusan' => $ti->id_jurusan]);
        Matakuliah::firstOrCreate(['nama_matakuliah' => 'Basis Data'], ['sks' => 3, 'id_jurusan' => $ti->id_jurusan]);
        Matakuliah::firstOrCreate(['nama_matakuliah' => 'Sistem Operasi'], ['sks' => 3, 'id_jurusan' => $ti->id_jurusan]);
        Matakuliah::firstOrCreate(['nama_matakuliah' => 'Sistem Informasi Manajemen'], ['sks' => 3, 'id_jurusan' => $si->id_jurusan]);
    }
}