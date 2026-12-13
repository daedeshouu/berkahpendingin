<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const BATAS_STOK_MENIPIS = 5;

    public function index()
    {
        $perStatus = Pesanan::select('status', DB::raw('count(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $stokMenipis = Produk::with('kategori')
            ->where('stok', '<=', self::BATAS_STOK_MENIPIS)
            ->orderBy('stok')
            ->orderBy('nama')
            ->take(6)
            ->get();

        $terlaris = DetailPesanan::select('produk_id', DB::raw('sum(jumlah) as terjual'))
            ->whereHas('pesanan', fn($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('produk_id')
            ->orderByDesc('terjual')
            ->with('produk')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalPesanan' => Pesanan::count(),
            'pesananBaru' => Pesanan::where('status', 'diproses')->count(),
            'pendapatan' => Pesanan::where('status', 'selesai')->sum('total'),
            'perStatus' => $perStatus,
            'pesananTerbaru' => Pesanan::with('user')->latest()->take(5)->get(),
            'stokMenipis' => $stokMenipis,
            'jumlahStokMenipis' => Produk::where('stok', '<=', self::BATAS_STOK_MENIPIS)->count(),
            'terlaris' => $terlaris,
            'perKategori' => Kategori::withCount('produks')->orderByDesc('produks_count')->get(),
        ]);
    }
}