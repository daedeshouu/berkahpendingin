<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Support\Angka;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    private function aturanJumlah(Produk $produk): array
    {
        return $produk->boleh_desimal
            ? ['required', 'numeric', 'min:0.1', 'decimal:0,1']
            : ['required', 'integer', 'min:1'];
    }

    private function rupiah($nilai): string
    {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }

    public function index()
    {
        $keranjang = session('keranjang', []);
        $produks = Produk::whereIn('id', array_keys($keranjang))->get();

        $items = $produks->map(fn ($p) => [
            'produk'   => $p,
            'jumlah'   => $keranjang[$p->id],
            'subtotal' => (int) round($p->harga * $keranjang[$p->id]),
        ]);

        $total = $items->sum('subtotal');

        return view('keranjang.index', compact('items', 'total'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => $this->aturanJumlah($produk)]);

        $keranjang = session('keranjang', []);
        $sudahAda = $keranjang[$produk->id] ?? 0;
        $jumlah = round($sudahAda + (float) $request->jumlah, 1);

        if ($jumlah > $produk->stok) {
            $sisa = max(0, round($produk->stok - $sudahAda, 1));
            $pesan = 'Stok ' . $produk->nama . ' tersisa ' . Angka::format($produk->stok) . ' ' . $produk->satuan;
            $pesan .= $sudahAda
                ? ', dan ' . Angka::format($sudahAda) . ' sudah ada di keranjang. Anda hanya bisa menambah ' . Angka::format($sisa) . ' lagi.'
                : '.';

            return back()->with('error', $pesan);
        }

        $keranjang[$produk->id] = $jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('success', Angka::format($request->jumlah) . " {$produk->satuan} {$produk->nama} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => $this->aturanJumlah($produk)]);

        $jumlah = round((float) $request->jumlah, 1);

        if ($jumlah > $produk->stok) {
            $pesan = 'Stok ' . $produk->nama . ' hanya tersisa ' . Angka::format($produk->stok) . ' ' . $produk->satuan . '.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 422);
            }

            return back()->with('error', $pesan);
        }

        $keranjang = session('keranjang', []);
        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id] = $jumlah;
            session(['keranjang' => $keranjang]);
        }

        if ($request->expectsJson()) {
            $total = Produk::whereIn('id', array_keys($keranjang))
                ->get()
                ->sum(fn ($p) => (int) round($p->harga * $keranjang[$p->id]));

            return response()->json([
                'subtotal' => $this->rupiah(round($produk->harga * ($keranjang[$produk->id] ?? 0))),
                'total'    => $this->rupiah($total),
            ]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}