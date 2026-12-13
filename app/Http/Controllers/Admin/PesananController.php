<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = Pesanan::with('user')
            ->when($request->status, fn($query, $s) => $query->where('status', $s))
            ->when($request->q, fn($query, $v) => $query->where(function ($w) use ($v) {
                $w->where('kode', 'like', "%{$v}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$v}%"));
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('user', 'details.produk');

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate(['status' => 'required|in:diproses,dikirim,selesai,dibatalkan']);

        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak bisa diubah.');
        }

        DB::transaction(function () use ($request, $pesanan) {
            if ($request->status === 'dibatalkan') {
                foreach ($pesanan->details as $detail) {
                    $detail->produk->increment('stok', $detail->jumlah);
                }
            }

            $pesanan->update(['status' => $request->status]);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}