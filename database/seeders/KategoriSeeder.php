<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       foreach ([
        'Kawat',
        'Komponen AC',
        'Komponen Kulkas & Freezer',
        'Bahan & Perlengkapan Instalasi',
        'Peralatan Teknisi',
    ] as $nama) {
        Kategori::create(['nama' => $nama]);
    } //
    }
}
