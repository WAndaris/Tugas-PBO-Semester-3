<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Ruang::firstOrCreate(
            ['nama' => 'Ruang Kelas 201'],
            ['keterangan' => 'Ruang teori kapasitas 40 orang']
        );
        $kelas102 = Ruang::firstOrCreate(
            ['nama' => 'Ruang Kelas 102'],
            ['keterangan' => 'Ruang teori']
        );
         $kelas205 = Ruang::firstOrCreate(
            ['nama' => 'Ruang Kelas 205'],
            ['keterangan' => 'Ruang teori']
        );
        $labKomputer = Ruang::firstOrCreate(
            ['nama' => 'Lab Komputer 1'],
            ['keterangan' => 'Laboratorium komputer, 30 unit PC']
        );
        $labJaringan = Ruang::firstOrCreate(
            ['nama' => 'Lab Jaringan'],
            ['keterangan' => 'Laboratorium jaringan komputer']
        );
        // ruang ini sengaja tidak dipakai jadwal apa pun, buat uji hapus yang berhasil
        Ruang::firstOrCreate(
            ['nama' => 'Ruang Seminar'],
            ['keterangan' => 'Belum dipakai jadwal']
        );

        $data = [];

        foreach ($data as [$ruangId, $kode, $nama, $kategori, $dosen, $waktu, $jumlah, $kondisi]) {
            Jadwal::updateOrCreate(
                ['kode' => $kode],
                [
                    'ruang_id' => $ruangId,
                    'nama' => $nama,
                    'kategori' => $kategori,
                    'dosen' => $dosen,
                    'waktu' => $waktu,
                    'jumlah' => $jumlah,
                    'kondisi' => $kondisi,
                ]
            );
        }
    }
}