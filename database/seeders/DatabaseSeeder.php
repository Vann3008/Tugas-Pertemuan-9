<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data Anggota
        $ani = Anggota::firstOrCreate(['nama' => 'Ani']);
        $budi = Anggota::firstOrCreate(['nama' => 'Budi']);
        $citra = Anggota::firstOrCreate(['nama' => 'Citra']);

        // Data Buku
        $buku1 = Buku::firstOrCreate([
            'judul' => 'Pemrograman Web'
        ]);

        $buku2 = Buku::firstOrCreate([
            'judul' => 'Basis Data'
        ]);

        // Data Peminjaman
        Peminjaman::firstOrCreate([
            'anggota_id' => $ani->id,
            'buku_id' => $buku1->id,
            'tanggal_pinjam' => '2026-12-01'
        ]);

        Peminjaman::firstOrCreate([
            'anggota_id' => $ani->id,
            'buku_id' => $buku2->id,
            'tanggal_pinjam' => '2026-12-02'
        ]);

        Peminjaman::firstOrCreate([
            'anggota_id' => $budi->id,
            'buku_id' => $buku2->id,
            'tanggal_pinjam' => '2026-12-03'
        ]);
    }
}