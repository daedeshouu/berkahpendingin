<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\Angka;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::where('user_id', auth()->id())->latest()->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        abort_if($pesanan->user_id !== auth()->id(), 403);

        $pesanan->load('details.produk');

        return view('pesanan.show', compact('pesanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alamat_pengiriman' => 'required|string|max:500',
            'catatan'           => 'nullable|string|max:500',
        ]);

        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($data, $keranjang) {
                $produks = Produk::whereIn('id', array_keys($keranjang))->lockForUpdate()->get();

                if ($produks->isEmpty()) {
                    throw new \RuntimeException('Produk di keranjang sudah tidak tersedia.');
                }

                $pesanan = Pesanan::create([
                    'user_id'           => auth()->id(),
                    'kode'              => 'PSN-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                    'total'             => 0,
                    'status'            => 'diproses',
                    'alamat_pengiriman' => $data['alamat_pengiriman'],
                    'catatan'           => $data['catatan'] ?? null,
                ]);

                $total = 0;

                foreach ($produks as $produk) {
                    $jumlah = (float) $keranjang[$produk->id];

                    if ($jumlah > $produk->stok) {
                        throw new \RuntimeException("Stok {$produk->nama} tidak mencukupi (tersisa " . Angka::format($produk->stok) . ").");
                    }

                    $subtotal = (int) round($produk->harga * $jumlah);

                    $pesanan->details()->create([
                        'produk_id'    => $produk->id,
                        'jumlah'       => $jumlah,
                        'harga_satuan' => $produk->harga,
                        'subtotal'     => $subtotal,
                    ]);

                    $produk->decrement('stok', $jumlah);
                    $total += $subtotal;
                }

                $pesanan->update(['total' => $total]);

                return $pesanan;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        session()->forget('keranjang');

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pesanan berhasil dibuat.');
    }
}