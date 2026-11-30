<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $pemrograman = Kategori::where('nama', 'Pemrograman')->first();

        if (!$pemrograman) {
            return;
        }

        $dataBuku = [
            [
                'kode' => 'BK001',
                'judul' => 'Dasar PHP',
                'kategori_id' => $pemrograman->id,
            ],
            [
                'kode' => 'BK002',
                'judul' => 'Belajar Laravel',
                'kategori_id' => $pemrograman->id,
            ],
        ];

        foreach ($dataBuku as $item) {
            Buku::firstOrCreate(
                ['kode' => $item['kode']],
                [
                    'judul' => $item['judul'],
                    'kategori_id' => $item['kategori_id'],
                ]
            );
        }
    }
}
