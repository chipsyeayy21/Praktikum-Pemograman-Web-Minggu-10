<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        foreach (['Pemrograman', 'Basis Data'] as $nama) {
            Kategori::firstOrCreate(['nama' => $nama]);
        }
    }
}
