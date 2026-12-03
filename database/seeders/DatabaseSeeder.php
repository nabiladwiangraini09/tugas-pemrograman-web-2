<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 100 Data Buku Otomatis
        for ($i = 1; $i <= 100; $i++) {
            Buku::create([
                'judul_buku' => 'Pemrograman Laravel ' . $i,
                'kategori' => 'Teknologi',
                'penulis' => 'Penulis ' . $i,
                'penerbit' => 'Penerbit Andi',
                'tahun_terbit' => rand(2020, 2026),
            ]);
        }

        // 2. Buat 100 Data Anggota Otomatis
        for ($i = 1; $i <= 100; $i++) {
            Anggota::create([
                'nama_anggota' => 'Mahasiswa ' . $i,
                'alamat' => 'Jl. Kampus No. ' . $i,
                'telepon' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        // 3. Buat 100 Data Peminjaman Otomatis (Menghubungkan Buku dan Anggota secara acak)
        for ($i = 1; $i <= 100; $i++) {
            Peminjaman::create([
                'buku_id' => rand(1, 100),
                'anggota_id' => rand(1, 100),
                'tanggal_pinjam' => now()->subDays(rand(1, 10)),
                'tanggal_kembali' => now()->addDays(rand(1, 5)),
                'status' => 'Dipinjam',
            ]);
        }
    }
}