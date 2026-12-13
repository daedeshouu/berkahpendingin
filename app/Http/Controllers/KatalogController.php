<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // key => [label, harga minimal (termasuk), harga maksimal (tidak termasuk)]
    private const RENTANG = [
        'a' => ['Di bawah Rp 50 rb', null, 50000],
        'b' => ['Rp 50 rb - 150 rb', 50000, 150000],
        'c' => ['Rp 150 rb - 500 rb', 150000, 500000],
        'd' => ['Di atas Rp 500 rb', 500000, null],
    ];

    public function index(Request $request)
    {
        $kategoris = Kategori::withCount('produks')->orderBy('nama')->get();

        $rentangHarga = [];
        foreach (self::RENTANG as $key => [$label, $min, $max]) {
            $rentangHarga[] = [
                'key' => $key,
                'label' => $label,
                'jumlah' => Produk::query()
                    ->when($min !== null, fn($q) => $q->where('harga', '>=', $min))
                    ->when($max !== null, fn($q) => $q->where('harga', '<', $max))
                    ->count(),
            ];
        }

        $query = Produk::with('kategori')
            ->when($request->q, fn($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->when($request->kategori, fn($q, $v) => $q->where('kategori_id', $v))
            ->when($request->stok, fn($q) => $q->where('stok', '>', 0));

        if (isset(self::RENTANG[$request->harga])) {
            [, $min, $max] = self::RENTANG[$request->harga];
            if ($min !== null) {
                $query->where('harga', '>=', $min);
            }
            if ($max !== null) {
                $query->where('harga', '<', $max);
            }
        }

        match ($request->urut) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            'terbaru' => $query->latest(),
            default => $query->orderBy('nama'),
        };

        $produks = $query->paginate(12)->withQueryString();

        return view('katalog', compact('kategoris', 'rentangHarga', 'produks'));
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori');

        $terkait = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('produk.show', compact('produk', 'terkait'));
    }
}