<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // Harga dan stok di bawah hanya contoh, sesuaikan dengan data toko.
        $kat = Kategori::pluck('id', 'nama');

        // Kawat 0.15 - 1.60 mm, kelipatan 0.05 (30 varian), dijual per ons
        $satuanTebal = 'mm';
        for ($i = 3; $i <= 32; $i++) {
            $tebal = round($i * 0.05, 2);
            Produk::create([
                'kategori_id'   => $kat['Kawat'],
                'nama'          => 'Kawat ' . number_format($tebal, 2) . ' ' . $satuanTebal,
                'ketebalan'     => $tebal,
                'satuan'        => 'ons',
                'boleh_desimal' => true,
                'harga'         => 1000 + (int) round($tebal * 10000),
                'stok'          => 100,
            ]);
        }

        $items = [
            'Komponen AC' => [
                ['Kapasitor AC', 'pcs', 45000],
                ['Remote AC', 'pcs', 60000],
            ],
            'Komponen Kulkas & Freezer' => [
                ['Kompresor Kulkas', 'unit', 650000],
                ['Timer Defrost', 'pcs', 55000],
                ['Heater Defrost', 'pcs', 70000],
                ['Relay Kompresor', 'pcs', 35000],
                ['Overload Protector', 'pcs', 30000],
                ['Fan Motor Kulkas', 'pcs', 85000],
                ['Pipa Kapiler', 'meter', 15000],
            ],
            'Bahan & Perlengkapan Instalasi' => [
                ['Pipa Tembaga AC', 'meter', 85000],
                ['Selang Pembuangan AC', 'meter', 8000],
                ['Bracket Outdoor AC', 'set', 75000],
                ['Duct Tape', 'roll', 15000],
                ['Flaring Nut', 'pcs', 10000],
                ['Isolasi Listrik', 'roll', 8000],
            ],
            'Peralatan Teknisi' => [
                ['Freon R32', 'tabung', 450000],
                ['Freon R410A', 'tabung', 650000],
                ['Freon R134a', 'tabung', 400000],
                ['Manifold Gauge', 'set', 350000],
                ['Vacuum Pump', 'unit', 1200000],
                ['Pipa Flaring Tool', 'set', 150000],
                ['Copper Tube Cutter', 'pcs', 90000],
            ],
        ];

        foreach ($items as $namaKategori => $daftar) {
            foreach ($daftar as [$nama, $satuan, $harga]) {
                Produk::create([
                    'kategori_id'   => $kat[$namaKategori],
                    'nama'          => $nama,
                    'satuan'        => $satuan,
                    'boleh_desimal' => $satuan === 'meter',
                    'harga'         => $harga,
                    'stok'          => 20,
                ]);
            }
        }
    }
}