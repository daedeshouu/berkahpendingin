<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesimalSeeder extends Seeder
{
    public function run(): void
    {
        $kawat = Kategori::where('nama', 'Kawat')->value('id');

        // Kawat: dijual per ons, ketebalan dalam mm
        Produk::where('kategori_id', $kawat)->update([
            'satuan'        => 'ons',
            'boleh_desimal' => true,
            'nama'          => DB::raw("REPLACE(nama, ' cm', ' mm')"),
        ]);

        // Produk lain yang wajar dijual pecahan
        Produk::whereIn('nama', ['Pipa Kapiler', 'Pipa Tembaga AC', 'Selang Pembuangan AC'])
            ->update(['boleh_desimal' => true]);
    }
}
